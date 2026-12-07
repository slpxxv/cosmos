<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Layout;

use Cosmos\Framework\View\Element\Template;
use SimpleXMLElement;

/**
 * Applies merged layout instructions to a Structure.
 *
 * Supported instructions:
 *   <container name label htmlTag htmlClass htmlId before after as/>
 *   <block name class template as before after ifconfig acl display><arguments/>...</block>
 *   <referenceContainer name htmlTag htmlClass display remove>...</referenceContainer>
 *   <referenceBlock name template class display remove><arguments/>...</referenceBlock>
 *   <move element destination as before after/>
 *   <remove name/>
 *   <head><title/><css src/><script src/><meta name content/><remove src/></head>
 *   <body><attribute name="class" value=""/>...</body>
 *
 * Moves and removals run after all other instructions, in that order.
 */
final class LayoutReader
{
    /** @var list<array<string, ?string>> */
    private array $moves = [];

    /** @var list<string> */
    private array $removals = [];

    private int $anonymous = 0;

    public function __construct(private readonly ArgumentParser $arguments = new ArgumentParser) {}

    public function read(SimpleXMLElement $layout, Structure $structure, PageHead $head): void
    {
        $this->moves = [];
        $this->removals = [];
        $this->children($layout, null, $structure, $head);

        foreach ($this->moves as $move) {
            $structure->move($move['element'], $move['destination'], $move['as'], $move['before'], $move['after']);
        }
        foreach ($this->removals as $name) {
            $structure->remove($name);
        }
    }

    private function children(SimpleXMLElement $node, ?string $parent, Structure $structure, PageHead $head): void
    {
        foreach ($node->children() as $child) {
            $this->instruction($child, $parent, $structure, $head);
        }
    }

    private function instruction(SimpleXMLElement $node, ?string $parent, Structure $structure, PageHead $head): void
    {
        $attributes = self::attributes($node);

        switch ($node->getName()) {
            case 'container':
                $name = $attributes['name'] ?? $this->anonymousName('container');
                $structure->declare($name, Structure::CONTAINER, $parent, self::without($attributes, 'name'));
                $this->children($node, $name, $structure, $head);
                break;

            case 'block':
                $name = $attributes['name'] ?? $this->anonymousName('block');
                $attributes['class'] ??= Template::class;
                $attributes['arguments'] = $this->blockArguments($node);
                $structure->declare($name, Structure::BLOCK, $parent, self::without($attributes, 'name'));
                $this->children($node, $name, $structure, $head);
                break;

            case 'referenceContainer':
            case 'referenceBlock':
                $name = $attributes['name'] ?? '';
                if (($attributes['remove'] ?? 'false') === 'true') {
                    $this->removals[] = $name;
                    break;
                }
                $update = self::without($attributes, 'name', 'remove');
                $arguments = $this->blockArguments($node);
                if ($arguments !== []) {
                    $update['arguments'] = $arguments;
                }
                $structure->update($name, $update);
                $this->children($node, $name, $structure, $head);
                break;

            case 'move':
                $this->moves[] = [
                    'element' => $attributes['element'] ?? '',
                    'destination' => $attributes['destination'] ?? '',
                    'as' => $attributes['as'] ?? null,
                    'before' => $attributes['before'] ?? null,
                    'after' => $attributes['after'] ?? null,
                ];
                break;

            case 'remove':
                $this->removals[] = $attributes['name'] ?? '';
                break;

            case 'head':
                $this->head($node, $head);
                break;

            case 'body':
                foreach ($node->children() as $child) {
                    if ($child->getName() === 'attribute' && (string) $child['name'] === 'class') {
                        $head->addBodyClass(...preg_split('/\s+/', trim((string) $child['value'])) ?: []);

                        continue;
                    }
                    $this->instruction($child, $parent, $structure, $head);
                }
                break;

            case 'arguments':
                break;
        }
    }

    private function head(SimpleXMLElement $node, PageHead $head): void
    {
        foreach ($node->children() as $child) {
            $attributes = self::attributes($child);
            match ($child->getName()) {
                'title' => $head->title = trim((string) $child),
                'css' => $head->css[$attributes['src']] = self::without($attributes, 'src'),
                'script' => $head->scripts[$attributes['src']] = self::without($attributes, 'src'),
                'meta' => $head->meta[$attributes['name']] = $attributes['content'] ?? '',
                'remove' => $head->removeAsset($attributes['src'] ?? ''),
                default => null,
            };
        }
    }

    /** @return array<string, mixed> */
    private function blockArguments(SimpleXMLElement $node): array
    {
        return isset($node->arguments) ? $this->arguments->parse($node->arguments) : [];
    }

    private function anonymousName(string $type): string
    {
        return sprintf('%s.anonymous.%d', $type, ++$this->anonymous);
    }

    /** @return array<string, string> */
    private static function attributes(SimpleXMLElement $node): array
    {
        $attributes = [];
        foreach ($node->attributes() as $key => $value) {
            $attributes[$key] = (string) $value;
        }

        return $attributes;
    }

    /** @param array<string, mixed> $attributes */
    private static function without(array $attributes, string ...$keys): array
    {
        return array_diff_key($attributes, array_flip($keys));
    }
}

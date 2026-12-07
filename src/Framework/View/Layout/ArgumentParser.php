<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Layout;

use SimpleXMLElement;

/**
 * Turns <arguments> into plain values. "object" and "url" arguments are kept as
 * Argument markers and resolved when the block is created.
 *
 *   <argument name="title" type="string" translate="true">Dashboard</argument>
 *   <argument name="limit" type="number">5</argument>
 *   <argument name="flag" type="boolean">true</argument>
 *   <argument name="items" type="array"><item name="a" type="string">A</item></argument>
 *   <argument name="view_model" type="object">Vendor\Module\UI\ViewModel\Foo</argument>
 *   <argument name="link" type="url" route="admin.dashboard"/>
 *   <argument name="label" type="config">general/locale/code</argument>
 */
final class ArgumentParser
{
    /** @return array<string, mixed> */
    public function parse(SimpleXMLElement $arguments): array
    {
        $result = [];
        foreach ($arguments->children() as $node) {
            $result[(string) $node['name']] = $this->value($node);
        }

        return $result;
    }

    private function value(SimpleXMLElement $node): mixed
    {
        $text = trim((string) $node);

        return match ((string) ($node['type'] ?? 'string')) {
            'boolean' => in_array(strtolower($text), ['1', 'true', 'yes'], true),
            'number' => str_contains($text, '.') ? (float) $text : (int) $text,
            'null' => null,
            'array' => $this->items($node),
            'object' => new Argument(Argument::OBJECT, $text),
            'url' => new Argument(Argument::URL, (string) $node['route'], $this->params($node)),
            'config' => new Argument(Argument::CONFIG, $text),
            default => isset($node['translate']) && (string) $node['translate'] === 'true'
                ? new Argument(Argument::TRANSLATE, $text)
                : $text,
        };
    }

    /** @return array<string, mixed> */
    private function items(SimpleXMLElement $node): array
    {
        $items = [];
        foreach ($node->children() as $item) {
            $name = (string) ($item['name'] ?? '');
            $value = $this->value($item);
            if ($name === '') {
                $items[] = $value;
            } else {
                $items[$name] = $value;
            }
        }

        return $items;
    }

    /** @return array<string, string> */
    private function params(SimpleXMLElement $node): array
    {
        $params = [];
        foreach ($node->children() as $param) {
            $params[(string) $param['name']] = trim((string) $param);
        }

        return $params;
    }
}

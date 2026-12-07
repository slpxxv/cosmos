<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Layout;

use Cosmos\Framework\Cache\CacheManager;
use Cosmos\Framework\View\DesignContext;
use Cosmos\Framework\View\Exception\ViewException;
use Cosmos\Framework\View\FileResolver;
use SimpleXMLElement;

/**
 * Collects layout XML files for a list of handles and merges them into one
 * document. <update handle="..."/> pulls in other handles in place.
 */
final class LayoutLoader
{
    public function __construct(
        private readonly FileResolver $files,
        private readonly DesignContext $design,
        private readonly CacheManager $cache,
    ) {}

    /**
     * @param  list<string>  $handles
     */
    public function load(array $handles): MergedLayout
    {
        $key = implode('|', [
            $this->design->area()->value,
            $this->design->theme()?->code ?? '-',
            implode(',', $handles),
        ]);

        $data = $this->cache->remember('layout', 'handles:'.md5($key), function () use ($handles): array {
            $merged = new SimpleXMLElement('<layout/>');
            $pageLayout = null;
            $loaded = [];
            foreach ($handles as $handle) {
                $this->mergeHandle($merged, $handle, 'layout', $loaded, $pageLayout);
            }

            $pageXml = null;
            if ($pageLayout !== null) {
                $page = new SimpleXMLElement('<layout/>');
                $ignored = null;
                $seen = [];
                $this->mergeHandle($page, $pageLayout, 'page_layout', $seen, $ignored);
                $pageXml = $page->asXML();
            }

            return ['layout' => $merged->asXML(), 'page' => $pageXml, 'pageLayout' => $pageLayout, 'handles' => array_keys($loaded)];
        });

        return new MergedLayout(
            new SimpleXMLElement($data['layout']),
            $data['page'] !== null ? new SimpleXMLElement($data['page']) : null,
            $data['pageLayout'],
            $data['handles'],
        );
    }

    /** @param array<string, true> $loaded */
    private function mergeHandle(SimpleXMLElement $target, string $handle, string $type, array &$loaded, ?string &$pageLayout): void
    {
        if (isset($loaded[$handle])) {
            return;
        }
        $loaded[$handle] = true;

        $files = $this->files->layoutFiles($handle, $type);
        if ($type === 'page_layout' && $files === []) {
            throw new ViewException(sprintf('Page layout "%s" not found.', $handle));
        }

        foreach ($files as $file) {
            $xml = $this->parse($file);
            if (isset($xml['layout'])) {
                $pageLayout = (string) $xml['layout'];
            }
            foreach ($xml->children() as $node) {
                if ($node->getName() === 'update') {
                    $this->mergeHandle($target, (string) $node['handle'], $type, $loaded, $pageLayout);

                    continue;
                }
                self::append($target, $node);
            }
        }
    }

    private function parse(string $file): SimpleXMLElement
    {
        $previous = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_file($file);
            if ($xml === false) {
                $error = libxml_get_last_error();
                throw new ViewException(sprintf(
                    'Invalid layout XML in %s:%d: %s', $file, $error->line ?? 0, trim($error->message ?? 'unknown error')
                ));
            }

            return $xml;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private static function append(SimpleXMLElement $target, SimpleXMLElement $node): void
    {
        $domTarget = dom_import_simplexml($target);
        $domTarget->appendChild($domTarget->ownerDocument->importNode(dom_import_simplexml($node), true));
    }
}

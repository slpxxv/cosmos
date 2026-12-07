<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Element;

/**
 * Outputs its "text" argument as-is (no escaping).
 */
class Text extends AbstractBlock
{
    protected function renderHtml(): string
    {
        return (string) $this->getData('text', '');
    }
}

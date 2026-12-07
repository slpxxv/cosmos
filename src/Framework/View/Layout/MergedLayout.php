<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Layout;

use SimpleXMLElement;

final readonly class MergedLayout
{
    /** @param list<string> $handles every handle that was loaded, updates included */
    public function __construct(
        public SimpleXMLElement $layout,
        public ?SimpleXMLElement $page,
        public ?string $pageLayout,
        public array $handles,
    ) {}
}

<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Layout;

final readonly class MergedLayout
{
    /**
     * @param  list<array<string, mixed>>  $layout  decoded layout files in apply order
     * @param  list<array<string, mixed>>  $page  decoded page layout files in apply order
     * @param  list<string>  $handles  every handle that was loaded, updates included
     */
    public function __construct(
        public array $layout,
        public array $page,
        public ?string $pageLayout,
        public array $handles,
    ) {}
}

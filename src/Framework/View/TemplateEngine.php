<?php

declare(strict_types=1);

namespace Cosmos\Framework\View;

use Illuminate\Contracts\View\Factory;

/**
 * Renders a template file with Blade.
 */
final readonly class TemplateEngine
{
    public function __construct(private Factory $views) {}

    /** @param array<string, mixed> $variables */
    public function render(string $file, array $variables): string
    {
        return $this->views->file($file, $variables)->render();
    }
}

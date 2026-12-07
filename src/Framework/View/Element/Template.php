<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Element;

use Cosmos\Framework\View\FileResolver;
use Cosmos\Framework\View\TemplateEngine;

/**
 * A block rendered from a Blade template resolved through the theme fallback.
 * Inside the template the block is available as $block and every argument as
 * a variable of the same name ($view_model, $title, ...).
 */
class Template extends AbstractBlock
{
    protected string $template = '';

    public function __construct(
        protected readonly FileResolver $files,
        protected readonly TemplateEngine $engine,
    ) {}

    public function setTemplate(string $template): static
    {
        $this->template = $template;

        return $this;
    }

    public function getTemplate(): string
    {
        return $this->template;
    }

    public function getTemplateFile(): string
    {
        return $this->files->template($this->template);
    }

    protected function renderHtml(): string
    {
        if ($this->template === '') {
            return '';
        }

        return $this->engine->render($this->getTemplateFile(), [...$this->getTemplateVariables(), 'block' => $this]);
    }

    /** @return array<string, mixed> */
    protected function getTemplateVariables(): array
    {
        return array_filter($this->data, fn ($key) => is_string($key) && preg_match('/^[a-z_][a-z0-9_]*$/i', $key), ARRAY_FILTER_USE_KEY);
    }
}

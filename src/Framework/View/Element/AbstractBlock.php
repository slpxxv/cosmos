<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Element;

use Cosmos\Framework\View\Layout\Layout;
use Illuminate\Support\HtmlString;

/**
 * Base class of every layout block.
 *
 * Arguments from layout XML end up in the block's data. Children are rendered
 * with getChildHtml('alias'); without an alias, all children are rendered.
 */
abstract class AbstractBlock
{
    protected ?Layout $layout = null;

    protected string $nameInLayout = '';

    /** @var array<string, mixed> */
    protected array $data = [];

    abstract protected function renderHtml(): string;

    public function setLayout(Layout $layout): static
    {
        $this->layout = $layout;

        return $this;
    }

    public function getLayout(): Layout
    {
        return $this->layout ?? throw new \LogicException(static::class.' is not attached to a layout.');
    }

    public function setNameInLayout(string $name): static
    {
        $this->nameInLayout = $name;

        return $this;
    }

    public function getNameInLayout(): string
    {
        return $this->nameInLayout;
    }

    public function getData(?string $key = null, mixed $default = null): mixed
    {
        return $key === null ? $this->data : data_get($this->data, $key, $default);
    }

    public function setData(string|array $key, mixed $value = null): static
    {
        if (is_array($key)) {
            $this->data = array_replace($this->data, $key);
        } else {
            $this->data[$key] = $value;
        }

        return $this;
    }

    public function hasData(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    /** Data passed by the controller with Page::with(). */
    public function pageData(?string $key = null, mixed $default = null): mixed
    {
        return $this->getLayout()->pageData($key, $default);
    }

    public function getChildHtml(string $alias = ''): HtmlString
    {
        return new HtmlString($this->getLayout()->renderChildren($this->nameInLayout, $alias === '' ? null : $alias));
    }

    public function getChildBlock(string $alias): ?AbstractBlock
    {
        return $this->getLayout()->childBlock($this->nameInLayout, $alias);
    }

    public function toHtml(): string
    {
        $this->beforeToHtml();

        return $this->renderHtml();
    }

    /** Hook for preparing data right before rendering. */
    protected function beforeToHtml(): void {}

    public function escapeHtml(mixed $value): string
    {
        return e((string) $value);
    }

    public function escapeAttr(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function getUrl(string $route, array $parameters = []): string
    {
        return route($route, $parameters);
    }

    public function getViewFileUrl(string $id): string
    {
        return $this->getLayout()->assets()->url($id);
    }

    public function __toString(): string
    {
        return $this->toHtml();
    }
}

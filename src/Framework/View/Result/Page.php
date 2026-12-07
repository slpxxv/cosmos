<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Result;

use Closure;
use Cosmos\Framework\View\PageRenderer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;

/**
 * Controller result that renders a page from layout handles.
 *
 *   return Page::make('admin_config_edit')->title('Settings')->with(['section' => $section]);
 *
 * The "default" handle is always loaded first.
 */
final class Page implements Responsable
{
    /** @var list<string> */
    private array $handles;

    private ?string $title = null;

    /** @var array<string, mixed> */
    private array $data = [];

    /** @var list<Closure> */
    private array $callbacks = [];

    private int $status = 200;

    private function __construct(string ...$handles)
    {
        $this->handles = array_values(array_unique(['default', ...$handles]));
    }

    public static function make(string ...$handles): self
    {
        return new self(...$handles);
    }

    public function addHandle(string ...$handles): self
    {
        $this->handles = array_values(array_unique([...$this->handles, ...$handles]));

        return $this;
    }

    public function title(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /** @param array<string, mixed>|string $key */
    public function with(array|string $key, mixed $value = null): self
    {
        $this->data = array_replace($this->data, is_array($key) ? $key : [$key => $value]);

        return $this;
    }

    /** Adjust the generated layout before rendering: fn (Layout $layout) => ... */
    public function tap(Closure $callback): self
    {
        $this->callbacks[] = $callback;

        return $this;
    }

    public function status(int $status): self
    {
        $this->status = $status;

        return $this;
    }

    /** @return list<string> */
    public function handles(): array
    {
        return $this->handles;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    /** @return array<string, mixed> */
    public function data(): array
    {
        return $this->data;
    }

    /** @return list<Closure> */
    public function callbacks(): array
    {
        return $this->callbacks;
    }

    public function render(): string
    {
        return app(PageRenderer::class)->render($this);
    }

    public function toResponse($request): Response
    {
        return new Response($this->render(), $this->status, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}

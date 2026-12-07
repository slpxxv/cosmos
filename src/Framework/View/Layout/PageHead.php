<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Layout;

/**
 * Head and body settings collected from <head> and <body> layout instructions.
 */
final class PageHead
{
    public string $title = '';

    /** @var array<string, array<string, string>> src => attributes */
    public array $css = [];

    /** @var array<string, array<string, string>> src => attributes */
    public array $scripts = [];

    /** @var array<string, string> */
    public array $meta = [];

    /** @var list<string> */
    public array $bodyClasses = [];

    public function addBodyClass(string ...$classes): void
    {
        foreach ($classes as $class) {
            if ($class !== '' && ! in_array($class, $this->bodyClasses, true)) {
                $this->bodyClasses[] = $class;
            }
        }
    }

    public function removeAsset(string $src): void
    {
        unset($this->css[$src], $this->scripts[$src]);
    }
}

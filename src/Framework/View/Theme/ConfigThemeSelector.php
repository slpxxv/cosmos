<?php

declare(strict_types=1);

namespace Cosmos\Framework\View\Theme;

use Cosmos\Framework\Config\ScopeConfig;
use Cosmos\Framework\View\Area;

/**
 * Reads the active theme from the "design/theme/<area>" setting.
 */
final readonly class ConfigThemeSelector implements ThemeSelector
{
    public function __construct(private ScopeConfig $config) {}

    public function select(Area $area): ?string
    {
        $code = $this->config->getValue('design/theme/'.$area->value);

        return is_string($code) && $code !== '' ? $code : null;
    }
}

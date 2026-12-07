<?php

declare(strict_types=1);

namespace Cosmos\Framework\Config;

/**
 * Read access to system settings ("section/group/field" paths).
 * The framework ships a static implementation; the Config module replaces it.
 */
interface ScopeConfig
{
    public const string SCOPE_DEFAULT = 'default';

    public function getValue(string $path, string $scope = self::SCOPE_DEFAULT, ?string $scopeId = null): mixed;

    public function isSetFlag(string $path, string $scope = self::SCOPE_DEFAULT, ?string $scopeId = null): bool;
}

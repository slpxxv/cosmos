<?php

declare(strict_types=1);

namespace Cosmos\Config\Domain\Repository;

use Cosmos\Config\Domain\Model\ConfigPath;
use Cosmos\Config\Domain\Model\Scope;

/**
 * Stored (non-default) setting values. Values are raw strings; processors
 * convert them to and from their runtime form.
 */
interface ConfigValueRepository
{
    /** @return array<string, ?string> path => raw value */
    public function allIn(Scope $scope): array;

    public function find(ConfigPath $path, Scope $scope): ?string;

    public function has(ConfigPath $path, Scope $scope): bool;

    public function save(ConfigPath $path, Scope $scope, ?string $value): void;

    public function delete(ConfigPath $path, Scope $scope): void;
}

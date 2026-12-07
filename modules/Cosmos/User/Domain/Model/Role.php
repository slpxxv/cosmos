<?php

declare(strict_types=1);

namespace Cosmos\User\Domain\Model;

use Cosmos\User\Domain\Exception\InvalidRole;

/**
 * A named set of ACL resources. A role with $allResources grants everything,
 * including resources added by modules installed later.
 */
final class Role
{
    /** @param list<string> $resources */
    public function __construct(
        public readonly ?int $id,
        private string $name,
        private bool $allResources = false,
        private array $resources = [],
    ) {
        $this->rename($name);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ($name === '' || mb_strlen($name) > 64) {
            throw new InvalidRole('Role name must be 1–64 characters long.');
        }
        $this->name = $name;
    }

    public function grantsAll(): bool
    {
        return $this->allResources;
    }

    /** @return list<string> */
    public function resources(): array
    {
        return $this->resources;
    }

    /** @param list<string> $resources */
    public function grant(bool $all, array $resources): void
    {
        $this->allResources = $all;
        $this->resources = $all ? [] : array_values(array_unique($resources));
    }

    public function allows(string $resource): bool
    {
        return $this->allResources || in_array($resource, $this->resources, true);
    }
}

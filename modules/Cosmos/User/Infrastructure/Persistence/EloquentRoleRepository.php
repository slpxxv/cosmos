<?php

declare(strict_types=1);

namespace Cosmos\User\Infrastructure\Persistence;

use Cosmos\User\Domain\Model\Role;
use Cosmos\User\Domain\Repository\RoleRepository;

final class EloquentRoleRepository implements RoleRepository
{
    public function find(int $id): ?Role
    {
        $record = RoleRecord::query()->find($id);

        return $record ? $this->toDomain($record) : null;
    }

    public function findByName(string $name): ?Role
    {
        $record = RoleRecord::query()->where('name', $name)->first();

        return $record ? $this->toDomain($record) : null;
    }

    public function save(Role $role): Role
    {
        $record = $role->id !== null ? RoleRecord::query()->findOrFail($role->id) : new RoleRecord;
        $record->fill([
            'name' => $role->name(),
            'all_resources' => $role->grantsAll(),
            'resources' => $role->resources(),
        ])->save();

        return $this->toDomain($record);
    }

    public function delete(int $id): void
    {
        RoleRecord::query()->whereKey($id)->delete();
    }

    public function countUsers(int $roleId): int
    {
        return AdminUserRecord::query()->where('role_id', $roleId)->count();
    }

    private function toDomain(RoleRecord $record): Role
    {
        return new Role($record->id, $record->name, $record->all_resources, $record->resources ?? []);
    }
}

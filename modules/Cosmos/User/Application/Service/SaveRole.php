<?php

declare(strict_types=1);

namespace Cosmos\User\Application\Service;

use Cosmos\User\Application\Acl\AclTree;
use Cosmos\User\Domain\Exception\InvalidRole;
use Cosmos\User\Domain\Exception\UserRuleViolation;
use Cosmos\User\Domain\Model\Role;
use Cosmos\User\Domain\Repository\AdminUserRepository;
use Cosmos\User\Domain\Repository\RoleRepository;

final readonly class SaveRole
{
    public function __construct(
        private RoleRepository $roles,
        private AdminUserRepository $users,
        private AclTree $acl,
    ) {}

    /** @param list<string> $resources */
    public function handle(?int $id, string $name, bool $allResources, array $resources): Role
    {
        $existing = $this->roles->findByName(trim($name));
        if ($existing !== null && $existing->id !== $id) {
            throw new InvalidRole(sprintf('A role named "%s" already exists.', $name));
        }

        $role = $id === null ? new Role(null, $name) : ($this->roles->find($id) ?? throw new InvalidRole('Role not found.'));
        $role->rename($name);

        if ($id !== null && $role->grantsAll() && ! $allResources
            && $this->roles->countUsers($id) > 0 && $this->users->countActiveSuperusers(exceptRoleId: $id) === 0) {
            throw new UserRuleViolation('At least one active user must keep a role with all resources.');
        }

        $role->grant($allResources, array_values(array_intersect($resources, $this->acl->ids())));

        return $this->roles->save($role);
    }
}

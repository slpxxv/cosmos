<?php

declare(strict_types=1);

namespace Cosmos\User\Application\Service;

use Cosmos\User\Domain\Exception\UserRuleViolation;
use Cosmos\User\Domain\Repository\AdminUserRepository;
use Cosmos\User\Domain\Repository\RoleRepository;

final readonly class DeleteAdminUser
{
    public function __construct(
        private AdminUserRepository $users,
        private RoleRepository $roles,
    ) {}

    public function handle(int $id, ?int $actingUserId): void
    {
        if ($id === $actingUserId) {
            throw new UserRuleViolation('You cannot delete your own account.');
        }

        $user = $this->users->find($id);
        if ($user === null) {
            return;
        }

        $isSuperuser = $user->isActive() && ($this->roles->find($user->roleId())?->grantsAll() ?? false);
        if ($isSuperuser && $this->users->countActiveSuperusers(exceptId: $id) === 0) {
            throw new UserRuleViolation('The last active user with full access cannot be deleted.');
        }

        $this->users->delete($id);
    }
}

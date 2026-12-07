<?php

declare(strict_types=1);

namespace Cosmos\User\Application\Service;

use Cosmos\User\Domain\Exception\UserRuleViolation;
use Cosmos\User\Domain\Repository\RoleRepository;

final readonly class DeleteRole
{
    public function __construct(private RoleRepository $roles) {}

    public function handle(int $id): void
    {
        $count = $this->roles->countUsers($id);
        if ($count > 0) {
            throw new UserRuleViolation(sprintf('The role is assigned to %d user(s); reassign them first.', $count));
        }
        $this->roles->delete($id);
    }
}

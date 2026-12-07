<?php

declare(strict_types=1);

namespace Cosmos\User\Domain\Model;

use Cosmos\User\Domain\Exception\InvalidAdminUser;

final class AdminUser
{
    public function __construct(
        public readonly ?int $id,
        private string $name,
        private string $email,
        private int $roleId,
        private bool $active = true,
        private ?string $locale = null,
    ) {
        $this->rename($name);
        $this->changeEmail($email);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function roleId(): int
    {
        return $this->roleId;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function locale(): ?string
    {
        return $this->locale;
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidAdminUser('Name is required.');
        }
        $this->name = $name;
    }

    public function changeEmail(string $email): void
    {
        $email = mb_strtolower(trim($email));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidAdminUser(sprintf('"%s" is not a valid email address.', $email));
        }
        $this->email = $email;
    }

    public function assignRole(int $roleId): void
    {
        $this->roleId = $roleId;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function setLocale(?string $locale): void
    {
        $this->locale = $locale ?: null;
    }
}

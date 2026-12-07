<?php

declare(strict_types=1);

namespace Cosmos\Framework\Acl;

/**
 * Answers whether the current admin user may access an ACL resource
 * (e.g. "Cosmos_Config::config"). Replaced by the User module.
 */
interface Authorization
{
    public function isAllowed(string $resource): bool;
}

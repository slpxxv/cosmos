<?php

declare(strict_types=1);

namespace Cosmos\User\Domain\Exception;

use DomainException;

/**
 * A change would break an invariant, e.g. removing the last active administrator.
 */
final class UserRuleViolation extends DomainException {}

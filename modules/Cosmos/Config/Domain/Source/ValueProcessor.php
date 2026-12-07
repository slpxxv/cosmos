<?php

declare(strict_types=1);

namespace Cosmos\Config\Domain\Source;

use Cosmos\Config\Domain\Structure\Field;

/**
 * Converts a field value between its stored form and its runtime form.
 */
interface ValueProcessor
{
    /** Form/CLI value → stored string. Return null to store "empty". */
    public function beforeSave(mixed $value, Field $field, ?string $current): ?string;

    /** Stored string → value returned by the config reader. */
    public function afterLoad(?string $stored, Field $field): mixed;
}

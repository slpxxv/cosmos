<?php

declare(strict_types=1);

namespace Cosmos\Config\Domain\Source;

/**
 * Options of select-like fields.
 */
interface OptionSource
{
    /** @return array<string|int, string> value => label */
    public function toOptions(): array;
}

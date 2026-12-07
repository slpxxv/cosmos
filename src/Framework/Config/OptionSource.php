<?php

declare(strict_types=1);

namespace Cosmos\Framework\Config;

/**
 * Options of select-like setting fields and form inputs.
 */
interface OptionSource
{
    /** @return array<string|int, string> value => label */
    public function toOptions(): array;
}

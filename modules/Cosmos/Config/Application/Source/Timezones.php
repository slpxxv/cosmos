<?php

declare(strict_types=1);

namespace Cosmos\Config\Application\Source;

use Cosmos\Config\Domain\Source\OptionSource;
use DateTimeZone;

final class Timezones implements OptionSource
{
    public function toOptions(): array
    {
        $zones = DateTimeZone::listIdentifiers();

        return array_combine($zones, array_map(fn (string $z) => str_replace('_', ' ', $z), $zones));
    }
}

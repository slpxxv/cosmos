<?php

declare(strict_types=1);

namespace Cosmos\Framework\View;

enum Area: string
{
    case Admin = 'admin';
    case Frontend = 'frontend';

    /** Directory shared by every area inside a module's view/ folder. */
    public const string BASE = 'base';
}

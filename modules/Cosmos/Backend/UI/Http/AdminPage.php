<?php

declare(strict_types=1);

namespace Cosmos\Backend\UI\Http;

use Cosmos\Framework\View\Result\Page;

/**
 * Shortcut for admin pages: Page with title and highlighted menu item.
 */
final class AdminPage
{
    public static function make(string $handle, string $title, ?string $activeMenu = null): Page
    {
        return Page::make($handle)->title($title)->with('active_menu', $activeMenu);
    }
}

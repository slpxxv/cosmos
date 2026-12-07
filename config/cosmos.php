<?php

return [
    /*
     * Directory scanned for modules: <modules_path>/<Vendor>/<Module>/module.json
     */
    'modules_path' => base_path('modules'),

    /*
     * Module enable/disable state. Written by `cosmos:module:enable|disable`.
     */
    'modules_state' => base_path('config/modules.php'),

    /*
     * Directory scanned for themes: <themes_path>/<area>/<Vendor>/<theme>/theme.json
     */
    'themes_path' => base_path('themes'),

    /*
     * URL segment of the administration area (/{admin_path}).
     */
    'admin_path' => env('COSMOS_ADMIN_PATH', 'admin'),

    /*
     * Public directory static files are deployed to (cosmos:static:deploy).
     */
    'static_path' => public_path('static'),
    'static_url' => env('COSMOS_STATIC_URL', '/static'),

    /*
     * Template wrapping every page (<html>, <head>, <body>).
     */
    'root_template' => 'Cosmos_Theme::root',

    /*
     * Fallback settings used when the Config module is disabled (path => value).
     */
    'settings' => [],
];

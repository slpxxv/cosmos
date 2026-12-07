<?php

return [
    'Cosmos_Backend::stores' => [
        'children' => [
            'Cosmos_Config::config' => [
                'children' => [
                    'Cosmos_Theme::design' => ['label' => 'Design', 'sort' => 20],
                ],
            ],
        ],
    ],
];

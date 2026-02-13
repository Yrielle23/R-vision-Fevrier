<?php
/**
 * Fichier de configuration de l'application
 */

return [
    'database' => [
        'host' => 'localhost',
        'dbname' => 'exchange',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'name' => 'Takalo-takalo',
        'debug' => true
    ],
    'upload' => [
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
    ]
];

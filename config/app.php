<?php



return [
    'url'  => $_ENV['APP_URL']  ?? 'http://localhost',
    'port' => $_ENV['APP_PORT'] ?? '8080',
    'env'  => $_ENV['APP_ENV']  ?? 'production',
];

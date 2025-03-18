<?php

$env = 'prod';

if (getenv('DEBUG') === '1') {
    $env = 'dev';
}

return [
    'base_url' => '//' . $_SERVER['HTTP_HOST'],
    'db_path' => __DIR__ . '/../data/current.db',
    'env' => $env,
];

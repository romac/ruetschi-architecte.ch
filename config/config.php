<?php

$env = 'prod';

if (getenv('APP_ENV') === 'dev') {
    $env = 'dev';
}

return [
    'env' => $env,
    'root' => realpath(__DIR__ . '/..'),
    'tmp_path' => realpath(__DIR__ . '/../tmp'),
    'db_path' => realpath(__DIR__ . '/../data/current.db'),
    'base_url' => '//' . $_SERVER['HTTP_HOST'],
];

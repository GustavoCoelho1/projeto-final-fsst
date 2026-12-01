<?php

declare(strict_types=1);

function connectDatabase(): PDO
{
    $config = [];
    foreach (['HOST', 'PORT', 'NAME', 'USER', 'PASSWORD'] as $key) {
        $value = getenv('APP_DB_' . $key);
        if ($value === false || $value === '') {
            throw new RuntimeException("Defina a variável APP_DB_{$key}.");
        }
        $config[$key] = $value;
    }

    return new PDO(
        "pgsql:host={$config['HOST']};port={$config['PORT']};dbname={$config['NAME']}",
        $config['USER'],
        $config['PASSWORD'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}

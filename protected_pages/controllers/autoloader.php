<?php

declare(strict_types=1);

spl_autoload_register(function (string $className) {
    $baseDir = __DIR__ . '/';

    $directories = [
        '',
        'member/',
        'trainer/',
        'admin/'
    ];

    foreach ($directories as $dir) {
        $file = $baseDir . $dir . $className . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

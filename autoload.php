<?php
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR;

    $paths = [
        $baseDir . 'models' . DIRECTORY_SEPARATOR . $class . '.php',
        $baseDir . 'controllers' . DIRECTORY_SEPARATOR . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});
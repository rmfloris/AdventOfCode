<?php

declare(strict_types=1);

spl_autoload_register(static function (string $className): void {
    $srcDir = __DIR__;
    $relativePath = str_replace('\\', DIRECTORY_SEPARATOR, ltrim($className, '\\')) . '.php';

    // 1. Direct match under src/ (in case a class already includes a year/path prefix)
    $directPath = $srcDir . DIRECTORY_SEPARATOR . $relativePath;
    if (is_readable($directPath)) {
        require_once $directPath;
        return;
    }

    // 2. Search across year directories (e.g., src/2026/, src/2025/)
    $yearDirs = glob($srcDir . DIRECTORY_SEPARATOR . '[0-9][0-9][0-9][0-9]', GLOB_ONLYDIR) ?: [];

    foreach ($yearDirs as $yearDir) {
        $candidates = [
            $yearDir . DIRECTORY_SEPARATOR . $relativePath,
            $yearDir . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . $relativePath,
        ];

        foreach ($candidates as $candidate) {
            if (is_readable($candidate)) {
                require_once $candidate;
                return;
            }
        }
    }
});
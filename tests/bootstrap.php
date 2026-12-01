<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$composerAutoload = $projectRoot . '/vendor/autoload.php';
$customAutoload = $projectRoot . '/src/autoload.php';

if (is_readable($composerAutoload)) {
    require_once $composerAutoload;
}

if (is_readable($customAutoload)) {
    require_once $customAutoload;
}
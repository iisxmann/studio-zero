#!/usr/bin/env php
<?php

declare(strict_types=1);

define('STUDIO_ZERO_ROOT', dirname(__DIR__));

require_once STUDIO_ZERO_ROOT . '/vendor/autoload.php';

use StudioZero\CLI\Menu;
use StudioZero\Util\Config;
use StudioZero\Util\FileSystem;

FileSystem::ensureDirectories(require STUDIO_ZERO_ROOT . '/config/paths.php');

$config = Config::load(STUDIO_ZERO_ROOT . '/config/app.php');

$menu = new Menu($config);
$menu->run();

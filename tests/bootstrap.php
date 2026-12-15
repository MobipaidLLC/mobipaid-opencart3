<?php

/**
 * PHPUnit bootstrap.
 *
 * Defines the OpenCart constants the extension reads, loads Composer's autoloader
 * (test classes are PSR-4 mapped in composer.json) and the OpenCart doubles.
 */

// phpcs:ignoreFile

define('MOBIPAID_SRC', dirname(__DIR__) . '/src');
define('DB_PREFIX', 'oc_');
define('DIR_CATALOG', MOBIPAID_SRC . '/catalog/');
define('DIR_APPLICATION', MOBIPAID_SRC . '/catalog/');
define('DIR_LOGS', sys_get_temp_dir() . '/mobipaid-opencart-tests-' . getmypid() . '/');

if (!is_dir(DIR_LOGS)) {
 mkdir(DIR_LOGS, 0700, true);
}

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once __DIR__ . '/stubs/opencart.php';

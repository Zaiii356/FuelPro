<?php

declare(strict_types=1);

define('APP_NAME', 'FuelPro');
define('BASE_PATH', dirname(__DIR__));
define('VIEW_PATH', BASE_PATH . '/views');

// PostgreSQL connection (reads environment variables on Render, defaults for local)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '5432');
define('DB_NAME', getenv('DB_NAME') ?: 'fuelpro_db');
define('DB_USER', getenv('DB_USER') ?: 'postgres');
define('DB_PASS', getenv('DB_PASS') ?: 'password123');
define('DB_SSLMODE', getenv('DB_SSLMODE') ?: 'prefer');

// Set to true only while developing; it shows PHP errors on screen.
define('APP_DEBUG', false);

date_default_timezone_set('Asia/Manila');
ini_set('display_errors', APP_DEBUG ? '1' : '0');
error_reporting(E_ALL); 

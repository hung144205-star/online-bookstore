<?php
// Load environment variables from .env file
$env = parse_ini_file('.env');
foreach ($env as $key => $value) {
    $_ENV[$key] = $value;
}

// Define constants
define('BASE_PATH', __DIR__ . '/..');
define('DB_HOST', $_ENV['DB_HOST']);
define('DB_NAME', $_ENV['DB_NAME']);
define('DB_USER', $_ENV['DB_USER']);
define('DB_PASS', $_ENV['DB_PASS']);
define('GOOGLE_API_KEY', $_ENV['googlebookskey']);
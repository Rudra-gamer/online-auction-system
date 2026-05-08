<?php
/**
 * Environment Variables Loader
 * Loads variables from .env file
 */

if (!defined('APP_ACCESS')) {
    die('Direct access not permitted');
}

/**
 * Store a variable in the process environment.
 * @param string $key
 * @param mixed $value
 * @return void
 */
function setEnvValue($key, $value)
{
    $key = trim((string) $key);
    if ($key === '') {
        return;
    }

    $value = is_scalar($value) ? (string) $value : '';
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv($key . '=' . $value);
}

/**
 * Load a PHP config array into the environment.
 * @param string $path
 * @return void
 */
function loadPhpEnv($path)
{
    if (!file_exists($path)) {
        return;
    }

    $vars = require $path;
    if (!is_array($vars)) {
        return;
    }

    foreach ($vars as $key => $value) {
        setEnvValue($key, $value);
    }
}

/**
 * Load .env file into $_ENV
 * @param string|null $path Path to .env file
 * @return void
 */
function loadEnvFile($path = null)
{
    if ($path === null || !file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '#') === 0 || strpos($line, '=') === false) {
            continue;
        }

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = ltrim($value);

        if (
            (strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
            (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)
        ) {
            $value = substr($value, 1, -1);
        }

        setEnvValue($key, $value);
    }
}

/**
 * Load runtime config from secure PHP file first, then .env fallbacks.
 * @return void
 */
function loadEnv()
{
    $projectRoot = dirname(dirname(__FILE__));
    loadPhpEnv(__DIR__ . '/runtime.php');
    loadEnvFile(__DIR__ . '/.env');
    loadEnvFile($projectRoot . '/.env');
}

/**
 * Get environment variable with fallback
 * @param string $key Variable name
 * @param mixed $default Default value if not found
 * @return mixed
 */
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    return $value;
}

// Load environment values on require
loadEnv();

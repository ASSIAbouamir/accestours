<?php
/**
 * Settings read from environment variables, with defaults for local development.
 * Copy .env.example to .env to change them. Never publish the .env file.
 */

function load_env_file(string $path): void
{
    if (!is_readable($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$name, $value] = array_map('trim', explode('=', $line, 2));
        if (getenv($name) === false) {
            putenv("$name=$value");
        }
    }
}

function config(string $name, string $default = ''): string
{
    $value = getenv($name);
    return $value === false ? $default : $value;
}

load_env_file(__DIR__ . '/.env');

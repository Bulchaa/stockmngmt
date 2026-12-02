<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Environment Loader for CodeIgniter 3
 * Loads .env file into $_ENV and getenv()
 * Place this at the top of index.php or in a hook
 */

function load_env($path = null)
{
    if ($path === null) {
        $path = FCPATH . '.env';
    }
    
    if (!file_exists($path)) {
        return false;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        $line = trim($line);
        
        // Skip comments
        if (strpos($line, '#') === 0) {
            continue;
        }
        
        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            if (strlen($value) >= 2 && 
                (($value[0] === '"' && $value[strlen($value)-1] === '"') ||
                 ($value[0] === "'" && $value[strlen($value)-1] === "'"))) {
                $value = substr($value, 1, -1);
            }
            
            // Set in $_ENV, $_SERVER, and getenv
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
            putenv("$key=$value");
        }
    }
    
    return true;
}

// Auto-load if .env exists
load_env();

/**
 * Helper function to get env with default
 */
if (!function_exists('env')) {
    function env($key, $default = null)
    {
        $value = getenv($key);
        if ($value === false) {
            return $default;
        }
        return $value;
    }
}

/**
 * Helper to get boolean env
 */
if (!function_exists('env_bool')) {
    function env_bool($key, $default = false)
    {
        $value = env($key);
        if ($value === false) {
            return $default;
        }
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}

/**
 * Helper to get int env
 */
if (!function_exists('env_int')) {
    function env_int($key, $default = 0)
    {
        $value = env($key);
        if ($value === false) {
            return $default;
        }
        return (int)$value;
    }
}
<?php
/**
 * Lightweight zero-dependency .env loader for SIMAS Kalimantan Tengah.
 * Loaded by index.php before CodeIgniter boots so ENVIRONMENT, base_url,
 * database credentials, and security flags work seamlessly on shared hosting & VPS.
 */
if (!function_exists('simas_load_env')) {
    function simas_load_env($env_file)
    {
        static $loaded = FALSE;
        if ($loaded || !is_file($env_file) || !is_readable($env_file)) {
            return;
        }
        $loaded = TRUE;

        $lines = @file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $trimmed[0] === '#' || strpos($trimmed, '=') === FALSE) {
                continue;
            }
            list($key, $val) = explode('=', $trimmed, 2);
            $key = trim($key);
            $val = trim($val);
            if ($key === '') {
                continue;
            }
            // Strip matching surrounding quotes
            $len = strlen($val);
            if ($len >= 2 && (($val[0] === '"' && $val[$len - 1] === '"') || ($val[0] === "'" && $val[$len - 1] === "'"))) {
                $val = substr($val, 1, -1);
            }
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $val;
            }
            if (getenv($key) === FALSE) {
                @putenv($key . '=' . $val);
            }
        }
    }
}

if (!function_exists('simas_env')) {
    function simas_env($key, $default = NULL)
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        $v = getenv($key);
        return ($v !== FALSE) ? $v : $default;
    }
}

if (!function_exists('simas_env_bool')) {
    function simas_env_bool($key, $default = FALSE)
    {
        $v = simas_env($key, NULL);
        if ($v === NULL || $v === '') {
            return (bool)$default;
        }
        return in_array(strtolower(trim((string)$v)), array('1', 'true', 'yes', 'on'), TRUE);
    }
}

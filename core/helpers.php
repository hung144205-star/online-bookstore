<?php

/**
 * Escape HTML characters
 */
function e($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Flash message helper
 */
function flash($key, $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return '';
    }
}

/**
 * Get old input value after validation fails
 */
function old($key, $default = '')
{
    return $_SESSION['old_input'][$key] ?? $default;
}

/**
 * Get app base URL path (supports subdirectory deployment).
 */
function base_url_path()
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

    // Fallback for Apache rewrites where SCRIPT_NAME may be /index.php.
    if ($basePath === '' || $basePath === '.' || $basePath === '/') {
        $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
        $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME']))) : '';

        if (!empty($documentRoot) && !empty($scriptDir) && strpos($scriptDir, $documentRoot) === 0) {
            $relative = substr($scriptDir, strlen($documentRoot));
            $relative = rtrim(str_replace('\\', '/', $relative), '/');
            if ($relative !== '') {
                $basePath = $relative;
            }
        }
    }

    return ($basePath === '' || $basePath === '.') ? '' : $basePath;
}

/**
 * Build an app URL with the correct base path.
 */
function url($path = '/')
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $basePath = base_url_path();
    $normalizedPath = '/' . ltrim($path, '/');

    if ($normalizedPath === '//') {
        $normalizedPath = '/';
    }

    return ($basePath === '') ? $normalizedPath : $basePath . $normalizedPath;
}

/**
 * URL to local placeholder image when a cover is missing/broken.
 */
function placeholder_cover_url()
{
    return url('/public/images/book-placeholder.svg');
}

/**
 * Resolve cover URL from DB/API to a usable source.
 */
function cover_url($cover)
{
    if (empty($cover)) {
        return placeholder_cover_url();
    }

    if (preg_match('#^https?://#i', $cover) || strpos($cover, '//') === 0) {
        return $cover;
    }

    return url('/' . ltrim($cover, '/'));
}

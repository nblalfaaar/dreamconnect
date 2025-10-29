<?php

if (!defined('BASE_URL')) {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $projectRootPath = realpath(__DIR__ . '/..');

    $baseUrl = '';
    if ($docRoot && $projectRootPath && strpos($projectRootPath, $docRoot) === 0) {
        $urlPath = str_replace('\\', '/', substr($projectRootPath, strlen($docRoot)));
        $baseUrl = $urlPath === '' ? '' : ('/' . ltrim($urlPath, '/'));
    } else {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $possible = rtrim(dirname($scriptName), '/');
        $baseUrl = ($possible === '/' || $possible === '\\') ? '' : $possible;
    }

    define('BASE_URL', $baseUrl);
}

if (!function_exists('asset')) {
    function asset($path) {
        $base = defined('BASE_URL') ? BASE_URL : '';
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}

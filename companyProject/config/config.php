<?php
// Prevent "Constant already defined" warnings
if (!defined('BASE_URL')) {
    // Dynamically detect the base URL path based on current request directory
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    if ($scriptName !== '') {
        $dir = dirname($scriptName);
        $dir = str_replace('\\', '/', $dir);
        // If it resolved to root slash, normalize to empty string
        if ($dir === '/') {
            $dir = '';
        }
        define('BASE_URL', $dir);
    } else {
        // Fallback for CLI or cases where SCRIPT_NAME is missing
        define('BASE_URL', '/Job%20Portal/companyProject');
    }
}
?>
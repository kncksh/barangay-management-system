<?php
// Base global configurations
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/barangay-management-system/');
}
define('APP_NAME', 'Barangay Management System');

// Include global utility files
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/session.php';
?>
<?php
/**
 * Meeting Scheduler CMS - Main Entry Point
 * Version: 1.0.0
 */

// Session configuration (must be set before session_start)
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session
session_start();

// Include configuration and database
require_once 'config/database.php';

// Get the requested page
$page = isset($_GET['page']) ? sanitizeInput($_GET['page']) : 'dashboard';

// Define allowed pages
$allowedPages = [
    'dashboard',
    'login',
    'register',
    'logout',
    'meetings',
    'add_meeting',
    'edit_meeting',
    'delete_meeting',
    'profile',
    'calendar'
];

// Check if page is allowed
if (!in_array($page, $allowedPages)) {
    $page = 'dashboard';
}

// Check authentication for protected pages
$publicPages = ['login', 'register'];
if (!in_array($page, $publicPages) && !isLoggedIn()) {
    redirect('index.php?page=login');
}

// Handle logout
if ($page === 'logout' && isLoggedIn()) {
    session_destroy();
    redirect('index.php?page=login');
}

// Include the requested page
$pageFile = "pages/{$page}.php";
if (file_exists($pageFile)) {
    include $pageFile;
} else {
    include 'pages/404.php';
}
?>


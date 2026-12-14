<?php
session_start();

// Générer le jeton CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// print_r($_SESSION);
require_once 'vendor/autoload.php';
require_once 'config.php';
require_once 'routes/web.php';

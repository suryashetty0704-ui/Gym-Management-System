<?php

require_once(__DIR__ . "/../config/app.php");

/*  Start session safely */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*  Check login */
if (!isset($_SESSION['admin_id'])) {
    header("Location: " . BASE_URL . "admin/login.php");
    exit;
}

/* Prevent browser cache */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
<?php

define("APP_NAME", "Gym Management System");

/* Protocol */
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443)
    ? "https://"
    : "http://";

/* Host */
$host = $_SERVER['HTTP_HOST'];

/*  FIXED BASE URL */
define("BASE_URL", $protocol . $host . "/gym-management/");
define("ADMIN_URL", BASE_URL . "admin/");
define("ASSETS_URL", BASE_URL . "assets/");
// ROOT PATH (server path)
define("ROOT_PATH", realpath(__DIR__ . "/../"));

// UPLOAD PATH (server)
define("UPLOAD_PATH", ROOT_PATH . "/assets/uploads/");

// UPLOAD URL (browser access)
define("UPLOAD_URL", ASSETS_URL . "uploads/");
/* Timezone */
date_default_timezone_set("Asia/Kolkata");

/*  SESSION FIX */
if (session_status() === PHP_SESSION_NONE) {

    // Create custom session folder
    $sessionPath = __DIR__ . '/../sessions';

    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0777, true);
    }

    ini_set('session.save_path', $sessionPath);

    // Session settings
    ini_set("session.cookie_httponly", 1);
    ini_set("session.use_only_cookies", 1);
    ini_set("session.use_strict_mode", 1);
    ini_set("session.cookie_path", "/");
    ini_set("session.cookie_secure", isset($_SERVER['HTTPS']));
    ini_set("session.cookie_samesite", "Lax");

    session_start();
}

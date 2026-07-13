<?php
require_once("../config/app.php");

session_unset();
session_destroy();

header("Location: " . BASE_URL . "admin/login.php");
exit;

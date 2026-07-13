<?php

$host = "localhost";
$db   = "gym_management";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);

    $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);      // ← ADDED
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,   false);                 // ← ADDED (safer, native types)

    // Relax strict mode so legacy GROUP BY queries work
    $pdo->exec("SET SESSION sql_mode = REPLACE(REPLACE(@@SESSION.sql_mode, 'ONLY_FULL_GROUP_BY', ''), ',,', ',')");

} catch (PDOException $e) {
    die("Database Connection Failed");
}

function safeQuery($pdo, $query, $params = [])
{
    if (stripos($query, 'DELETE FROM') !== false) {
        die("❌ Direct DELETE not allowed. Use recycle system.");
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt;
}

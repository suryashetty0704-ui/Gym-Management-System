<?php

function createNotification($pdo, $member_id, $title, $message, $type)
{
    $stmt = $pdo->prepare("
        INSERT INTO notifications 
        (member_id, title, message, notification_type) 
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $member_id,
        $title,
        $message,
        $type
    ]);
}

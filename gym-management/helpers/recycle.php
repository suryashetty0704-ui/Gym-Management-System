<?php

function softDelete($pdo, $table, $id)
{
    $stmt = $pdo->prepare("
        UPDATE `$table` 
        SET is_deleted = 1, deleted_at = NOW() 
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}

function restoreRecord($pdo, $table, $id)
{
    $stmt = $pdo->prepare("
        UPDATE `$table` 
        SET is_deleted = 0, deleted_at = NULL 
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}

function forceDelete($pdo, $table, $id)
{
    $stmt = $pdo->prepare("DELETE FROM `$table` WHERE id = ?");
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}

function getDeletedRecords($pdo, $table)
{
    $stmt = $pdo->query("
        SELECT *, 
        DATEDIFF(NOW(), deleted_at) as days_passed 
        FROM `$table` 
        WHERE is_deleted = 1
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Удаляем все связанные назначения
        $pdo->prepare("DELETE FROM assignments WHERE request_id = ?")
            ->execute([$_POST['request_id']]);
            
        // Помечаем заявку как отмененную
        $pdo->prepare("UPDATE requests SET cancelled = 1 WHERE id = ? AND user_id = ?")
            ->execute([$_POST['request_id'], $_SESSION['user_id']]);
            
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Ошибка: " . $e->getMessage());
    }
}

header("Location: view_requests.php");
exit();
?>
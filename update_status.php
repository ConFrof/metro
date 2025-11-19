<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transactionStarted = false;
    try {
        // Проверяем наличие активной транзакции
        if (!$pdo->inTransaction()) {
            $pdo->beginTransaction();
            $transactionStarted = true;
        }

        $requestId = $_POST['request_id'];
        $newStatus = $_POST['status'];
        $staffId = $_SESSION['user_id'];

        // Обновляем статус для текущего сотрудника
        $stmt = $pdo->prepare("UPDATE assignments SET status = ? 
                             WHERE request_id = ? AND staff_id = ?");
        $stmt->execute([$newStatus, $requestId, $staffId]);

        if ($newStatus === 'Завершено') {
            // Обновляем все назначения
            $pdo->prepare("UPDATE assignments SET status = 'Завершено' 
                          WHERE request_id = ?")
                ->execute([$requestId]);
            
            // Обновляем основную заявку
            $pdo->prepare("UPDATE requests SET status = 'Завершено' 
                          WHERE id = ?")
                ->execute([$requestId]);

            $pdo->prepare("DELETE FROM assignments WHERE request_id = ? AND staff_id = ?")
                ->execute([$_POST['request_id'], $_SESSION['user_id']]);
            // Обрабатываем ожидающие заявки
        }

        if ($transactionStarted) {
            $pdo->commit();
        }
        
    } catch (Exception $e) {
        // Откатываем только если транзакция была начата
        if ($transactionStarted && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Ошибка: " . $e->getMessage());
    }
}

header("Location: dashboard.php");
exit();
?>
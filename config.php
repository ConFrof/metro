<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = 'localhost';
$db   = 'metro_assist';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
if (!function_exists('assignStaff')) {
    function assignStaff($requestId) {
        global $pdo;
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("
                SELECT type, baggage, required_date, required_time 
                FROM requests 
                WHERE id = ? 
                FOR UPDATE
            ");
            $stmt->execute([$requestId]);
            $request = $stmt->fetch();
            
            if (!$request) {
                $pdo->rollBack();
                return false;
            }
            $required = match($request['type']) {
                'vision' => $request['baggage'] ? 2 : 1,
                'wheelchair' => $request['baggage'] ? 3 : 2,
                default => 1
            };
            $stmt = $pdo->prepare("
                SELECT u.id 
                FROM users u
                WHERE u.role = 'staff'
                AND NOT EXISTS (
                    SELECT 1 
                    FROM assignments a
                    JOIN requests r ON a.request_id = r.id
                    WHERE a.staff_id = u.id
                    AND r.required_date = ?
                    AND r.required_time = ?
                    AND a.status != 'Завершено'
                )
                LIMIT ?
            ");
            
            $stmt->execute([
                $request['required_date'],
                $request['required_time'],
                $required
            ]);
            
            $availableStaff = $stmt->fetchAll();

            if (count($availableStaff) >= $required) {
                foreach (array_slice($availableStaff, 0, $required) as $staff) {
                    $pdo->prepare("
                        INSERT INTO assignments 
                        (request_id, staff_id, status)
                        VALUES (?, ?, 'Назначено')
                    ")->execute([$requestId, $staff['id']]);
                }
                $status = 'Назначено';
            } else {
                $status = 'В ожидании';
            }
            $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?")
                ->execute([$status, $requestId]);

            $pdo->commit();
            return true;

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Ошибка распределения: " . $e->getMessage());
            return false;
        }
    }
}
?>
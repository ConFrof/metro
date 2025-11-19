<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$isStaff = ($_SESSION['role'] === 'staff');
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $fullName = trim($user['last_name'] . ' ' . $user['first_name'] . ' ' . ($user['middle_name'] ?? ''));
    if ($isStaff) {
        $stmt = $pdo->prepare("
            SELECT 
                r.id AS request_id, 
                r.status,
                r.required_date,
                r.required_time,
                r.from_station,
                r.to_station,
                r.type,
                r.baggage,
                CONCAT(p.last_name, ' ', p.first_name, ' ', COALESCE(p.middle_name, '')) as passenger_name,
                GROUP_CONCAT(CONCAT(s.last_name, ' ', s.first_name) SEPARATOR ', ') as team
            FROM assignments a
            JOIN requests r ON a.request_id = r.id
            JOIN users p ON r.user_id = p.id
            LEFT JOIN assignments a2 ON r.id = a2.request_id
            LEFT JOIN users s ON a2.staff_id = s.id
            WHERE a.staff_id = ?
            GROUP BY r.id
            ORDER BY r.required_date DESC, r.required_time DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $tasks = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>МЕТРОПОМОЩЬ | Сервис сопровождения</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');
        
        body {
            font-family: 'Press Start 2P', cursive;
            background-color: #0d0d21;
            color: #e0e0e0;
            min-height: 100vh;
            overflow-x: hidden;
            image-rendering: pixelated;
        }
        
        .pixel-border {
            border: 4px solid #6366f1;
            box-shadow: 8px 8px 0px rgba(99, 102, 241, 0.3);
        }
        
        .pixel-btn {
            position: relative;
            border: 3px solid #e0e0e0;
            box-shadow: 5px 5px 0px rgba(224, 224, 224, 0.3);
            transition: all 0.1s ease;
        }
        
        .pixel-btn:hover {
            transform: translate(2px, 2px);
            box-shadow: 3px 3px 0px rgba(224, 224, 224, 0.3);
        }
        
        .pixel-btn:active {
            transform: translate(4px, 4px);
            box-shadow: 1px 1px 0px rgba(224, 224, 224, 0.3);
        }
        
        .metro-map-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400"><rect width="400" height="400" fill="%230d0d21"/><path d="M50,50 L350,50 M50,100 L350,100 M50,150 L350,150 M50,200 L350,200 M50,250 L350,250 M50,300 L350,300 M50,350 L350,350 M50,50 L50,350 M100,50 L100,350 M150,50 L150,350 M200,50 L200,350 M250,50 L250,350 M300,50 L300,350 M350,50 L350,350" stroke="%236366f1" stroke-width="3"/><circle cx="100" cy="100" r="10" fill="%23ef4444"/><circle cx="200" cy="100" r="10" fill="%23f59e0b"/><circle cx="300" cy="100" r="10" fill="%238b5cf6"/><circle cx="100" cy="200" r="10" fill="%2310b981"/><circle cx="200" cy="200" r="10" fill="%233b82f6"/><circle cx="300" cy="200" r="10" fill="%23ec4899"/><circle cx="100" cy="300" r="10" fill="%23f97316"/><circle cx="200" cy="300" r="10" fill="%238b5cf6"/><circle cx="300" cy="300" r="10" fill="%23ef4444"/></svg>');
            opacity: 0.15;
            z-index: -1;
            animation: bgMove 60s linear infinite;
        }
        
        @keyframes bgMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-50%, -50%); }
        }
        
        .pixel-text {
            text-shadow: 3px 3px 0 #6366f1;
        }
        
        .pixel-dots {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 4px 4px;
            opacity: 0.1;
            pointer-events: none;
        }
        
        .pixel-train-icon {
            image-rendering: pixelated;
            width: 80px;
            height: 80px;
        }
        
        .pixel-input {
            background-color: #1e293b;
            border: 3px solid #6366f1;
            color: #e0e0e0;
            caret-color: #6366f1;
            font-size: 12px;
        }
        
        .pixel-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }
        
        .pixel-link {
            position: relative;
            display: inline-block;
            transition: all 0.2s;
        }
        
        .pixel-link:hover {
            color: #6366f1;
        }
        
        .pixel-select {
            background-color: #1e293b;
            border: 3px solid #6366f1;
            color: #e0e0e0;
            font-size: 12px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='3' stroke-linecap='square' stroke-linejoin='miter'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }
        
        .pixel-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 3px solid #6366f1;
            background-color: #1e293b;
            position: relative;
            cursor: pointer;
        }
        
        .pixel-checkbox:checked {
            background-color: #6366f1;
        }
        
        .pixel-checkbox:checked::after {
            content: "✓";
            position: absolute;
            color: #e0e0e0;
            font-size: 14px;
            left: 2px;
            top: -2px;
        }
        
        .pixel-card {
            background: rgba(15, 23, 42, 0.8);
            border: 3px solid #6366f1;
            box-shadow: 8px 8px 0px rgba(99, 102, 241, 0.3);
        }
        
        .pixel-status {
            border: 2px solid;
            padding: 4px 8px;
            font-size: 10px;
            display: inline-flex;
            align-items: center;
        }
        
        .pixel-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
            display: inline-block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="text-gray-100">
    <div class="pixel-dots"></div>
    <div class="metro-map-bg"></div>
    
    <div class="relative min-h-screen flex flex-col px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Header -->
        <header class="py-4">
            <div class="container mx-auto flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <svg class="pixel-train-icon text-indigo-400" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                        <rect x="2" y="12" width="28" height="10" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                        <rect x="2" y="8" width="28" height="4" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                        <rect x="2" y="22" width="28" height="4" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                        <rect x="6" y="14" width="4" height="4" fill="#f8fafc"/>
                        <rect x="12" y="14" width="4" height="4" fill="#f8fafc"/>
                        <rect x="18" y="14" width="4" height="4" fill="#f8fafc"/>
                        <rect x="24" y="14" width="4" height="4" fill="#f8fafc"/>
                        <circle cx="8" cy="24" r="3" fill="#1e293b" stroke="#e0e0e0" stroke-width="2"/>
                        <circle cx="24" cy="24" r="3" fill="#1e293b" stroke="#e0e0e0" stroke-width="2"/>
                        <rect x="2" y="12" width="2" height="10" fill="#e0e0e0"/>
                        <rect x="28" y="12" width="2" height="10" fill="#e0e0e0"/>
                        <rect x="8" y="8" width="2" height="4" fill="#e0e0e0"/>
                        <rect x="22" y="8" width="2" height="4" fill="#e0e0e0"/>
                    </svg>
                    <h1 class="text-xl font-bold text-indigo-400 pixel-text">Метропомощь</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="text-indigo-400 hover:text-white">
                        <i class="fas fa-bell text-xl"></i>
                    </button>
                    <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>
                    <a href="index.php" class="pixel-btn bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-xs">
                        <i class="fas fa-sign-out-alt mr-2"></i> ВЫЙТИ
                    </a>
                </div>
            </div>
        </header>

        <?php if ($isStaff): ?>
            <main class="flex-1 container mx-auto py-6">
                <div class="mb-8">
                    <h2 class="text-lg md:text-xl font-bold text-indigo-400 mb-2 pixel-text">
                        <i class="fas fa-tasks mr-2"></i> АКТИВНЫЕ ЗАДАНИЯ
                    </h2>
                    <div class="h-1 bg-indigo-900 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500" style="width: 80%"></div>
                    </div>
                </div>
                
                <?php if (empty($tasks)): ?>
                    <div class="pixel-card p-8 text-center">
                        <div class="text-4xl mb-4">🎉</div>
                        <p class="text-sm text-slate-400">НА ДАННЫЙ МОМЕНТ У ВАС НЕТ АКТИВНЫХ ЗАДАНИЙ</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($tasks as $task): ?>
                            <div class="pixel-card fade-in">
                                <div class="p-4 border-b border-indigo-800">
                                    <?php if (!empty($task['status'])): ?>
                                        <div class="pixel-status <?= str_replace(' ', '-', $task['status']) == 'В-процессе' ? 'border-yellow-500 text-yellow-500' : 'border-green-500 text-green-500' ?>">
                                            <span class="pixel-status-dot <?= str_replace(' ', '-', $task['status']) == 'В-процессе' ? 'bg-yellow-500' : 'bg-green-500' ?>"></span>
                                            <?= htmlspecialchars($task['status']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-xs text-slate-400 mt-2">
                                        <i class="fas fa-calendar-alt mr-1"></i> 
                                        <?= date('d.m.Y в H:i', strtotime($task['required_date'] . ' ' . $task['required_time'])) ?>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="mb-3">
                                        <div class="text-xs text-slate-400 mb-1"><i class="fas fa-user mr-2"></i>ПАССАЖИР:</div>
                                        <div class="text-sm"><?= htmlspecialchars($task['passenger_name']) ?></div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-xs text-slate-400 mb-1"><i class="fas fa-route mr-2"></i>МАРШРУТ:</div>
                                        <div class="text-sm flex items-center">
                                            <span><?= htmlspecialchars($task['from_station']) ?></span>
                                            <span class="mx-2 text-xs text-slate-400">→</span>
                                            <span><?= htmlspecialchars($task['to_station']) ?></span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="text-xs text-slate-400 mb-1"><i class="fas fa-wheelchair mr-2"></i>ТИП:</div>
                                        <div class="text-sm">
                                            <?= match($task['type']) {
                                                'vision' => 'СЛАБОВИДЯЩИЙ',
                                                'wheelchair' => 'КОЛЯСОЧНИК'
                                            } ?>
                                            <?= $task['baggage'] ? ' С БАГАЖОМ' : '' ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($task['team'])): ?>
                                        <div>
                                            <div class="text-xs text-slate-400 mb-1"><i class="fas fa-users mr-2"></i>КОМАНДА:</div>
                                            <div class="text-sm"><?= htmlspecialchars($task['team']) ?></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <form method="POST" action="update_status.php" class="p-4 border-t border-indigo-800 flex gap-3">
                                    <input type="hidden" name="request_id" value="<?= $task['request_id'] ?>">
                                    <select name="status" class="pixel-select flex-1 text-xs">
                                        <option value="В процессе">📌 В ПРОЦЕССЕ</option>
                                        <option value="Завершено">✅ ЗАВЕРШЕНО</option>
                                    </select>
                                    <button type="submit" class="pixel-btn bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 text-xs">
                                        <i class="fas fa-sync-alt mr-1"></i> ОБНОВИТЬ
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        <?php else: ?>
            <!-- Main Content for Regular User -->
            <main class="flex-1 container mx-auto py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <a href="create_request.php" class="pixel-card p-6 text-center hover:bg-indigo-900/50 transition-colors">
                        <div class="w-16 h-16 rounded-full bg-indigo-600 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-white text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-bold mb-2">НОВАЯ ЗАЯВКА</h3>
                        <p class="text-xs text-slate-400">СОЗДАТЬ ЗАПРОС НА СОПРОВОЖДЕНИЕ</p>
                        <div class="mt-4 w-full">
                            <div class="h-1 bg-indigo-900 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500" style="width: 30%"></div>
                            </div>
                        </div>
                    </a>
                    
                    <a href="view_requests.php" class="pixel-card p-6 text-center hover:bg-indigo-900/50 transition-colors">
                        <div class="w-16 h-16 rounded-full bg-indigo-600 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clipboard-list text-white text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-bold mb-2">МОИ ЗАЯВКИ</h3>
                        <p class="text-xs text-slate-400">ПРОСМОТР ТЕКУЩИХ ЗАПРОСОВ</p>
                        <div class="mt-4 w-full">
                            <div class="h-1 bg-indigo-900 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500" style="width: 70%"></div>
                            </div>
                        </div>
                    </a>
                </div>
                
                <!-- Status Info -->
                <div class="pixel-card p-6">
                    <h3 class="text-sm font-bold mb-4 flex items-center">
                        <i class="fas fa-info-circle text-indigo-400 mr-2"></i>
                        СТАТУС СЕРВИСА
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-indigo-900/20 rounded-lg p-3 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center mr-3">
                                <i class="fas fa-check-circle text-green-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">СЕРВИС</p>
                                <p class="text-sm">ДОСТУПЕН</p>
                            </div>
                        </div>
                        <div class="bg-indigo-900/20 rounded-lg p-3 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-blue-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">ВРЕМЯ РАБОТЫ</p>
                                <p class="text-sm">КРУГЛОСУТОЧНО</p>
                            </div>
                        </div>
                        <div class="bg-indigo-900/20 rounded-lg p-3 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                                <i class="fas fa-phone-alt text-purple-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">ПОДДЕРЖКА</p>
                                <p class="text-sm">+7 977-512-53-58</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        <?php endif; ?>

        <footer class="py-6 border-t border-indigo-900/50">
            <div class="container mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <p class="text-xs text-slate-400">© 2025 МЕТРОПОМОЩЬ. ВСЕ ПРАВА ЗАЩИЩЕНЫ.</p>
                    </div>
                    <div class="flex space-x-6">
                        <a href="#" class="text-slate-400 hover:text-indigo-400">
                            <i class="fab fa-vk"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-indigo-400">
                            <i class="fab fa-telegram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.fade-in');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = `all 0.5s ease-out ${index * 0.1}s`;
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 300 + index * 100);
            });
        });
    </script>
</body>
</html>
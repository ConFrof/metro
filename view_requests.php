<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT r.*, 
        GROUP_CONCAT(CONCAT(u.last_name, ' ', u.first_name) SEPARATOR ', ') as staff_list
        FROM requests r
        LEFT JOIN assignments a ON r.id = a.request_id
        LEFT JOIN users u ON a.staff_id = u.id
        WHERE r.user_id = ?
        GROUP BY r.id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>
    <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заявки | Сервис сопровождения</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        
        .status {
            padding: 0.25rem 0.5rem;
            border-radius: 0;
            font-size: 0.625rem;
            text-transform: uppercase;
            border: 2px solid;
            box-shadow: 3px 3px 0px rgba(0,0,0,0.2);
        }
        
        .В-ожидании {
            background-color: rgba(234, 179, 8, 0.1);
            color: #f59e0b;
            border-color: #f59e0b;
        }
        
        .Подтверждена {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-color: #10b981;
        }
        
        .Выполнена {
            background-color: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            border-color: #6366f1;
        }
        
        .Отменена {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: #ef4444;
        }
        
        .pixel-card {
            background-color: #1e293b;
            border: 3px solid #6366f1;
            box-shadow: 6px 6px 0px rgba(99, 102, 241, 0.3);
        }
        
        .pixel-card:hover {
            transform: translate(2px, 2px);
            box-shadow: 4px 4px 0px rgba(99, 102, 241, 0.3);
        }
        
        .pixel-divider {
            border-top: 2px dashed #6366f1;
        }
    </style>
</head>
<body class="text-gray-100">
    <div class="pixel-dots"></div>
    <div class="metro-map-bg"></div>
    
    <div class="relative min-h-screen px-4 sm:px-6 lg:px-8 py-8 overflow-hidden">
        <!-- Header -->
        <div class="relative z-10 max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4"> <!-- Уменьшен margin-bottom с mb-8 на mb-4 -->
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-indigo-400 mb-2 pixel-text">
                        <span class="inline-block mr-2">🚇</span> МОИ ЗАЯВКИ
                    </h1>
                    <p class="text-xs text-slate-400">СЕРВИС СОПРОВОЖДЕНИЯ В МЕТРОПОЛИТЕНЕ</p>
                </div>
                <a href="dashboard.php" class="text-xs px-4 py-2 pixel-btn bg-slate-900 text-slate-300 flex items-center gap-2">
                    <span>←</span> НАЗАД
                </a>
            </div>
            
            <?php if (empty($requests)): ?>
                <!-- Empty State -->
                <div class="pixel-card p-6 text-center max-w-md mx-auto">
                    <div class="text-4xl mb-4 text-slate-400">
                        📭
                    </div>
                    <h3 class="text-sm font-bold text-slate-200 mb-2">НЕТ АКТИВНЫХ ЗАЯВОК</h3>
                    <p class="text-xs text-slate-400 mb-4">У ВАС ПОКА НЕТ АКТИВНЫХ ЗАЯВОК НА СОПРОВОЖДЕНИЕ</p>
                    <a href="create_request.php" class="inline-block px-6 py-2 pixel-btn bg-indigo-600 text-white text-xs">
                        + СОЗДАТЬ ЗАЯВКУ
                    </a>
                </div>
            <?php else: ?>
                <!-- Requests Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-0"> <!-- Добавлен mt-0 вместо стандартного отступа -->
                    <?php foreach ($requests as $req): ?>
                        <div class="pixel-card p-4">
                            <!-- Card Header -->
                            <div class="flex justify-between items-start mb-3">
                                <div class="status <?= str_replace(' ', '-', $req['status']) ?>">
                                    <?= $req['status'] ?>
                                    <?= $req['cancelled'] ? '(ОТМЕНЕНА)' : '' ?>
                                </div>
                                <div class="text-xs text-slate-400 bg-slate-900 px-2 py-1 border border-slate-700">
                                    🕒 <?= date('d M H:i', strtotime($req['required_date'] . ' ' . $req['required_time'])) ?>
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="space-y-2 text-xs">
                                <div class="flex items-start">
                                    <div class="text-slate-400 mr-2 w-4">
                                        🚉
                                    </div>
                                    <div>
                                        <p class="text-slate-500">МАРШРУТ</p>
                                        <p><?= $req['from_station'] ?> → <?= $req['to_station'] ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="text-slate-400 mr-2 w-4">
                                        👤
                                    </div>
                                    <div>
                                        <p class="text-slate-500">ТИП СОПРОВОЖДЕНИЯ</p>
                                        <p>
                                            <?= $req['type'] === 'vision' ? 'СЛАБОВИДЯЩИЙ' : 'КОЛЯСОЧНИК' ?>
                                            <?= $req['baggage'] ? 'С БАГАЖОМ' : '' ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <?php if ($req['staff_list']): ?>
                                    <div class="flex items-start">
                                        <div class="text-slate-400 mr-2 w-4">
                                            👥
                                        </div>
                                        <div>
                                            <p class="text-slate-500">СОТРУДНИКИ</p>
                                            <p><?= htmlspecialchars($req['staff_list']) ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Card Footer -->
                            <?php if ($req['status'] === 'В ожидании' && !$req['cancelled']): ?>
                                <div class="pixel-divider mt-3 mb-3"></div>
                                <form action="cancel_request.php" method="POST">
                                    <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                    <button type="submit" class="w-full py-2 pixel-btn bg-red-600 text-white text-xs">
                                        ✖ ОТМЕНИТЬ ЗАЯВКУ
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Footer -->
            <div class="mt-8 text-center text-xs text-slate-500">
                <p>СЕРВИС СОПРОВОЖДЕНИЯ В МЕТРОПОЛИТЕНЕ © <?= date('Y') ?></p>
            </div>
        </div>
    </div>
    
    <script>
        // Анимация для элементов при загрузке
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.pixel-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = `all 0.3s ease-out ${index * 0.1}s`;
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 300 + index * 100);
            });
        });
    </script>
</body>
</html>
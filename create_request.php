<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = [
            $_SESSION['user_id'],
            $_POST['type'],
            $_POST['from_station'],
            $_POST['to_station'],
            isset($_POST['baggage']) ? 1 : 0,
            $_POST['required_date'],
            $_POST['required_time']
        ];

        $stmt = $pdo->prepare("
            INSERT INTO requests 
            (user_id, type, from_station, to_station, baggage, required_date, required_time)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute($data);
        
        $requestId = $pdo->lastInsertId();
        assignStaff($requestId);
        
        header("Location: view_requests.php");
        exit();

    } catch (PDOException $e) {
        $error = "Ошибка: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Метро-Ассист | Новая заявка</title>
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
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in { animation: fadeIn 0.5s ease-out forwards; }
    </style>
</head>
<body class="text-gray-100">
    <div class="pixel-dots"></div>
    <div class="metro-map-bg"></div>
    
    <div class="relative min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="relative z-10 w-full max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-8 text-center">
                <svg class="pixel-train-icon mx-auto text-indigo-400" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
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
                <h1 class="text-xl md:text-2xl font-bold text-indigo-400 mb-2 pixel-text mt-4">
                    НОВАЯ ЗАЯВКА
                </h1>
                <p class="text-xs text-slate-400">СЕРВИС СОПРОВОЖДЕНИЯ В МЕТРО</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="bg-red-500/20 border border-red-500/50 text-red-100 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <span>Ошибка при создании заявки</span>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="bg-slate-900 p-6 pixel-border fade-in">
                <form method="POST" class="request-form space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Type -->
                        <div class="space-y-2">
                            <label class="block text-xs text-slate-300">
                                <i class="fas fa-wheelchair mr-2"></i>ТИП СОПРОВОЖДЕНИЯ
                            </label>
                            <select name="type" required class="w-full px-4 py-3 pixel-select">
                                <option value="vision">СЛАБОВИДЯЩИЙ</option>
                                <option value="wheelchair">КОЛЯСОЧНИК</option>
                            </select>
                        </div>

                        <!-- From Station -->
                        <div class="space-y-2">
                            <label class="block text-xs text-slate-300">
                                <i class="fas fa-map-marker-alt mr-2"></i>ОТ СТАНЦИИ
                            </label>
                            <select name="from_station" required class="w-full px-4 py-3 pixel-select">
                                <option>НОВОКОСИНО</option>
                                <option>НОВОГИРЕЕВО</option>
                                <option>ПЕРОВО</option>
                                <option>ШОССЕ ЭНТУЗИАСТОВ</option>
                                <option>АВИАМОТОРНАЯ</option>
                                <option>ПЛОЩАДЬ ИЛЬИЧА</option>
                                <option>МАРКСИСТСКАЯ</option>
                                <option>ТРЕТЬЯКОВСКАЯ</option>
                            </select>
                        </div>

                        <!-- To Station -->
                        <div class="space-y-2">
                            <label class="block text-xs text-slate-300">
                                <i class="fas fa-map-marker-alt mr-2"></i>ДО СТАНЦИИ
                            </label>
                            <select name="to_station" required class="w-full px-4 py-3 pixel-select">
                                <option>НОВОКОСИНО</option>
                                <option>НОВОГИРЕЕВО</option>
                                <option>ПЕРОВО</option>
                                <option>ШОССЕ ЭНТУЗИАСТОВ</option>
                                <option>АВИАМОТОРНАЯ</option>
                                <option>ПЛОЩАДЬ ИЛЬИЧА</option>
                                <option>МАРКСИСТСКАЯ</option>
                                <option>ТРЕТЬЯКОВСКАЯ</option>
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="space-y-2">
                            <label class="block text-xs text-slate-300">
                                <i class="fas fa-calendar-alt mr-2"></i>ДАТА
                            </label>
                            <input type="date" name="required_date" required class="w-full px-4 py-3 pixel-input">
                        </div>

                        <!-- Time -->
                        <div class="space-y-2">
                            <label class="block text-xs text-slate-300">
                                <i class="fas fa-clock mr-2"></i>ВРЕМЯ
                            </label>
                            <input type="time" name="required_time" required class="w-full px-4 py-3 pixel-input">
                        </div>

                        <!-- Baggage -->
                        <div class="space-y-2 flex items-center col-span-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="baggage" class="pixel-checkbox">
                                <span class="ml-3 text-xs text-slate-300">
                                    <i class="fas fa-suitcase mr-1"></i> ЕСТЬ БАГАЖ
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white pixel-btn">
                            <div class="flex items-center justify-center space-x-2">
                                <i class="fas fa-paper-plane"></i>
                                <span>СОЗДАТЬ ЗАЯВКУ</span>
                            </div>
                        </button>
                    </div>
                </form>
                
                <!-- Back Link -->
                <div class="mt-6 text-center">
                    <a href="dashboard.php" class="text-xs text-slate-400 pixel-link inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter" class="mr-2">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>НАЗАД</span>
                    </a>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-6 text-center text-slate-500 text-xs">
                <p>СЕРВИС СОПРОВОЖДЕНИЯ ПАССАЖИРОВ В МЕТРОПОЛИТЕНЕ</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('.request-form');
            if (form) {
                form.style.opacity = '0';
                form.style.transform = 'translateY(20px)';
                form.style.transition = 'all 0.5s ease-out';
                
                setTimeout(() => {
                    form.style.opacity = '1';
                    form.style.transform = 'translateY(0)';
                }, 300);
            }
        });
    </script>
</body>
</html> 
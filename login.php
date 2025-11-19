<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'user';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
        $stmt->execute([$username, $role]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            echo '<script>window.location.href = "dashboard.php";</script>';
            exit();
        } else {
            $error = "Неверные данные!";
        }
    } catch (PDOException $e) {
        $error = "Ошибка системы!";
    }
}

$role = $_GET['role'] ?? 'user';
?>
<!DOCTYPE html> 
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Сервис сопровождения</title>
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
    </style>
</head>
<body class="text-gray-100">
    <div class="pixel-dots"></div>
    <div class="metro-map-bg"></div>
    
    <div class="relative min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Main content -->
        <div class="relative z-10 w-full max-w-md mx-auto">
            <div class="mb-8 text-center">
                <svg class="pixel-train-icon mx-auto text-indigo-400" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                    <!-- Новая пиксельная иконка поезда -->
                    <rect x="2" y="12" width="28" height="10" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                    <rect x="2" y="8" width="28" height="4" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                    <rect x="2" y="22" width="28" height="4" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                    <!-- Окна -->
                    <rect x="6" y="14" width="4" height="4" fill="#f8fafc"/>
                    <rect x="12" y="14" width="4" height="4" fill="#f8fafc"/>
                    <rect x="18" y="14" width="4" height="4" fill="#f8fafc"/>
                    <rect x="24" y="14" width="4" height="4" fill="#f8fafc"/>
                    <!-- Колеса -->
                    <circle cx="8" cy="24" r="3" fill="#1e293b" stroke="#e0e0e0" stroke-width="2"/>
                    <circle cx="24" cy="24" r="3" fill="#1e293b" stroke="#e0e0e0" stroke-width="2"/>
                    <!-- Детали -->
                    <rect x="2" y="12" width="2" height="10" fill="#e0e0e0"/>
                    <rect x="28" y="12" width="2" height="10" fill="#e0e0e0"/>
                    <rect x="8" y="8" width="2" height="4" fill="#e0e0e0"/>
                    <rect x="22" y="8" width="2" height="4" fill="#e0e0e0"/>
                </svg>
            </div>
            
            <div class="bg-slate-900 p-6 pixel-border">
                <!-- Заголовок -->
                <div class="text-center mb-8">
                    <h1 class="text-xl md:text-2xl font-bold text-indigo-400 mb-2 pixel-text">
                        СОПРОВОЖДЕНИЕ В МЕТРОПОЛИТЕНЕ
                    </h1>
                    <p class="text-xs text-slate-400">ВХОД В СИСТЕМУ</p>
                </div>
                
                <!-- Форма -->
                <form method="POST" class="space-y-6">
                    <!-- Поле логина -->
                    <div class="relative">
                        <div class="flex items-center">
                            <div class="absolute left-3 text-indigo-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                name="username" 
                                placeholder="ЛОГИН" 
                                required
                                class="w-full pl-10 pr-4 py-3 pixel-input placeholder-slate-500"
                            >
                        </div>
                    </div>
                    
                    <!-- Поле пароля -->
                    <div class="relative">
                        <div class="flex items-center">
                            <div class="absolute left-3 text-indigo-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                name="password" 
                                placeholder="ПАРОЛЬ" 
                                required
                                class="w-full pl-10 pr-4 py-3 pixel-input placeholder-slate-500"
                            >
                        </div>
                    </div>
                    
                    <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
                    
                    <!-- Кнопка входа -->
                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white pixel-btn"
                    >
                        <div class="flex items-center justify-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                            <span>ВОЙТИ</span>
                        </div>
                    </button>
                </form>
                
                <!-- Ссылка назад -->
                <div class="mt-6 text-center">
                    <a 
                        href="index.php" 
                        class="text-xs text-slate-400 pixel-link inline-flex items-center"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter" class="mr-2">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>НА ГЛАВНУЮ</span>
                    </a>
                </div>
            </div>
            
            <!-- Подсказка -->
            <div class="mt-6 text-center text-slate-500 text-xs">
                <p>СЕРВИС СОПРОВОЖДЕНИЯ ПАССАЖИРОВ В МЕТРОПОЛИТЕНЕ</p>
            </div>
        </div>
    </div>
    
    <script>
        // Анимация для элементов формы при загрузке
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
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
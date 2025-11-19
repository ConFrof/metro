<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Метропомощь</title>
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
    </style>
</head>
<body class="text-gray-100">
    <div class="pixel-dots"></div>
    <div class="metro-map-bg"></div>
    
    <div class="relative min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Main content -->
        <div class="relative z-10 w-full max-w-md mx-auto text-center">
            <div class="mb-8">
                <svg class="pixel-train-icon mx-auto text-indigo-400" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                    <!-- Pixel train icon -->
                    <rect x="4" y="12" width="24" height="8" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                    <rect x="4" y="8" width="24" height="4" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                    <rect x="4" y="20" width="24" height="4" fill="#6366f1" stroke="#e0e0e0" stroke-width="2"/>
                    <rect x="8" y="16" width="4" height="4" fill="#f8fafc"/>
                    <rect x="16" y="16" width="4" height="4" fill="#f8fafc"/>
                    <rect x="24" y="16" width="4" height="4" fill="#f8fafc"/>
                    <rect x="4" y="12" width="2" height="8" fill="#e0e0e0"/>
                    <rect x="26" y="12" width="2" height="8" fill="#e0e0e0"/>
                </svg>
            </div>
            
            <h1 class="text-4xl sm:text-5xl font-bold mb-4 text-white pixel-text">Метропомощь</h1>
            <p class="text-sm sm:text-base text-gray-300 mb-8">Сервис по помощи передвижения<br>в Московском Метрополитене</p>
            
            <div class="space-y-4 mb-8">
                <a href="login.php?role=user" class="pixel-btn block w-full px-6 py-4 bg-indigo-600 rounded-none font-medium text-white">
                    <div class="flex items-center justify-center space-x-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="image-rendering: pixelated;">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Пассажир</span>
                    </div>
                </a>
                
                <a href="login.php?role=staff" class="pixel-btn block w-full px-6 py-4 bg-blue-600 rounded-none font-medium text-white">
                    <div class="flex items-center justify-center space-x-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="image-rendering: pixelated;">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <span>Сотрудник</span>
                    </div>
                </a>
            </div>
            
            <p class="text-xs sm:text-sm text-gray-400">
                Нет аккаунта? 
                <a href="register.php" class="text-indigo-300 hover:text-indigo-200 font-medium">Зарегистрируйтесь</a>
            </p>
        </div>
    </div>
</body>
</html>
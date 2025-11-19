<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интерактивная карта метро на CSS</title>
    <style>
        /* Общие стили */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    color: #333;
    padding: 20px;
}

.metro-app {
    max-width: 1000px;
    margin: 0 auto;
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
}

/* Контейнер карты */
.metro-map-container {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

/* Стили карты метро */
.metro-map {
    position: relative;
    width: 100%;
    height: 500px;
    background-color: #f9f9f9;
    border: 3px solid #2c3e50;
    border-radius: 8px;
    overflow: hidden;
}

/* Линии метро */
.metro-line {
    position: absolute;
    height: 8px;
    border-radius: 4px;
}

.purple-line {
    background-color: #8B5CF6;
    width: 60%;
    top: 30%;
    left: 10%;
}

.green-line {
    background-color: #10B981;
    width: 40%;
    top: 60%;
    left: 30%;
    transform: rotate(45deg);
}

/* Станции */
.station {
    position: absolute;
    cursor: pointer;
    z-index: 10;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.station-dot {
    display: block;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px;
    transition: all 0.3s ease;
}

.station-dot.purple {
    box-shadow: 0 0 0 2px #8B5CF6;
    background-color: #8B5CF6;
}

.station-dot.green {
    box-shadow: 0 0 0 2px #10B981;
    background-color: #10B981;
}

.station-name {
    margin-top: 5px;
    font-size: 12px;
    font-weight: bold;
    color: #2c3e50;
    opacity: 0;
    transition: opacity 0.3s ease;
    text-align: center;
    background-color: white;
    padding: 2px 5px;
    border-radius: 3px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.station:hover .station-name {
    opacity: 1;
}

.station-input {
    display: none;
}

.station-input:checked + .station-dot {
    transform: scale(1.5);
    box-shadow: 0 0 0 3px, 0 0 10px 5px rgba(0,0,0,0.2);
}

/* Пересадки */
.transfer {
    position: absolute;
    z-index: 15;
}

.transfer-dot {
    display: block;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: white;
    border: 4px solid #8B5CF6;
    box-shadow: 0 0 0 4px #10B981;
    cursor: pointer;
}

/* Позиционирование станций */
#novokosino {
    top: 30%;
    left: 10%;
}

#novogireevo {
    top: 30%;
    left: 30%;
}

#perovo {
    top: 30%;
    left: 50%;
}

#krylatskoe {
    top: 60%;
    left: 30%;
}

#molodezhnaya {
    top: 70%;
    left: 50%;
}

#transfer-1 {
    top: 45%;
    left: 40%;
}

/* Маршрут */
.route {
    position: absolute;
    background-color: #6366f1;
    height: 4px;
    transform-origin: left center;
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 5;
}

/* Анимация маршрута */
@keyframes routeAnimation {
    0% { background-position: 0% 50%; }
    100% { background-position: 100% 50%; }
}

.route.active {
    background: linear-gradient(90deg, #6366f1 50%, transparent 50%);
    background-size: 200% 100%;
    animation: routeAnimation 2s linear infinite;
}

/* Панель управления */
.station-controls {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    position: relative;
}

.station-selector {
    flex: 1;
}

.station-selector h3 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.selected-station {
    display: block;
    padding: 12px 15px;
    border: 2px solid #ddd;
    border-radius: 6px;
    cursor: pointer;
    background-color: white;
    transition: all 0.3s ease;
}

.selected-station:hover {
    border-color: #8B5CF6;
}

.selected-station span {
    display: inline-block;
    min-width: 100px;
}

.hidden-input {
    display: none;
}

/* Dropdown меню */
.dropdown-container {
    position: relative;
}

.stations-dropdown {
    position: absolute;
    top: 100%;
    width: 100%;
    max-height: 0;
    overflow: hidden;
    background-color: white;
    border-radius: 6px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: max-height 0.3s ease, opacity 0.3s ease;
    opacity: 0;
    z-index: 100;
}

.from-dropdown {
    left: 0;
}

.to-dropdown {
    right: 0;
}

.dropdown-item {
    display: block;
    padding: 10px 15px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.dropdown-item:hover {
    background-color: #f0f0f0;
}

/* Показываем dropdown при фокусе */
#from-station-label:focus-within ~ .dropdown-container .from-dropdown,
#to-station-label:focus-within ~ .dropdown-container .to-dropdown {
    max-height: 300px;
    opacity: 1;
}

/* Информация о маршруте */
.route-info {
    margin-top: 30px;
    padding: 20px;
    background-color: #f0f5ff;
    border-radius: 8px;
    border-left: 4px solid #6366f1;
}

.route-info h2 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.info-content p {
    color: #4a5568;
}

/* Логика отображения маршрута */
#from-novokosino:checked ~ #to-novogireevo:checked ~ .metro-map .route {
    opacity: 1;
    width: 20%;
    top: 30%;
    left: 10%;
    transform: rotate(0deg);
}

#from-novogireevo:checked ~ #to-perovo:checked ~ .metro-map .route {
    opacity: 1;
    width: 20%;
    top: 30%;
    left: 30%;
    transform: rotate(0deg);
}

/* Обновляем выбранные станции в интерфейсе */
#from-novokosino:checked ~ .station-controls #from-station-label span::after {
    content: "Новокосино";
}

#from-novogireevo:checked ~ .station-controls #from-station-label span::after {
    content: "Новогиреево";
}

#from-perovo:checked ~ .station-controls #from-station-label span::after {
    content: "Перово";
}

#to-novokosino:checked ~ .station-controls #to-station-label span::after {
    content: "Новокосино";
}

#to-novogireevo:checked ~ .station-controls #to-station-label span::after {
    content: "Новогиреево";
}

#to-perovo:checked ~ .station-controls #to-station-label span::after {
    content: "Перово";
}

/* Адаптивность */
@media (max-width: 768px) {
    .metro-map {
        height: 400px;
    }
    
    .station-controls {
        flex-direction: column;
    }
    
    .stations-dropdown {
        width: 100%;
    }
    
    .to-dropdown {
        left: 0;
        right: auto;
    }
}
    </style>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="metro-app">
        <h1>Московское метро</h1>
        
        <div class="metro-map-container">
            <!-- Карта метро -->
            <div class="metro-map">
                <!-- Линии метро -->
                <div class="metro-line purple-line"></div>
                <div class="metro-line green-line"></div>
                
                <!-- Станции фиолетовой линии -->
                <div class="station" id="novokosino">
                    <label for="station-novokosino" class="station-dot purple"></label>
                    <span class="station-name">Новокосино</span>
                    <input type="radio" name="station" id="station-novokosino" class="station-input">
                </div>
                
                <div class="station" id="novogireevo">
                    <label for="station-novogireevo" class="station-dot purple"></label>
                    <span class="station-name">Новогиреево</span>
                    <input type="radio" name="station" id="station-novogireevo" class="station-input">
                </div>
                
                <div class="station" id="perovo">
                    <label for="station-perovo" class="station-dot purple"></label>
                    <span class="station-name">Перово</span>
                    <input type="radio" name="station" id="station-perovo" class="station-input">
                </div>
                
                <!-- Станции зеленой линии -->
                <div class="station" id="krylatskoe">
                    <label for="station-krylatskoe" class="station-dot green"></label>
                    <span class="station-name">Крылатское</span>
                    <input type="radio" name="station" id="station-krylatskoe" class="station-input">
                </div>
                
                <div class="station" id="molodezhnaya">
                    <label for="station-molodezhnaya" class="station-dot green"></label>
                    <span class="station-name">Молодёжная</span>
                    <input type="radio" name="station" id="station-molodezhnaya" class="station-input">
                </div>
                
                <!-- Пересадки -->
                <div class="transfer" id="transfer-1">
                    <label for="station-transfer-1" class="transfer-dot"></label>
                    <input type="radio" name="station" id="station-transfer-1" class="station-input">
                </div>
                
                <!-- Маршрут -->
                <div class="route"></div>
            </div>
            
            <!-- Панель выбора станций -->
            <div class="station-controls">
                <div class="station-selector">
                    <h3>От станции:</h3>
                    <label for="from-station" class="selected-station" id="from-station-label">
                        <span>Не выбрано</span>
                    </label>
                </div>
                
                <div class="station-selector">
                    <h3>До станции:</h3>
                    <label for="to-station" class="selected-station" id="to-station-label">
                        <span>Не выбрано</span>
                    </label>
                </div>
                
                <!-- Скрытые радиокнопки для выбора станций -->
                <input type="radio" name="from-station" id="from-novokosino" class="hidden-input">
                <input type="radio" name="from-station" id="from-novogireevo" class="hidden-input">
                <input type="radio" name="from-station" id="from-perovo" class="hidden-input">
                <input type="radio" name="from-station" id="from-krylatskoe" class="hidden-input">
                <input type="radio" name="from-station" id="from-molodezhnaya" class="hidden-input">
                
                <input type="radio" name="to-station" id="to-novokosino" class="hidden-input">
                <input type="radio" name="to-station" id="to-novogireevo" class="hidden-input">
                <input type="radio" name="to-station" id="to-perovo" class="hidden-input">
                <input type="radio" name="to-station" id="to-krylatskoe" class="hidden-input">
                <input type="radio" name="to-station" id="to-molodezhnaya" class="hidden-input">
                
                <!-- Dropdown меню -->
                <div class="dropdown-container">
                    <div class="stations-dropdown from-dropdown">
                        <label for="from-novokosino" class="dropdown-item">Новокосино</label>
                        <label for="from-novogireevo" class="dropdown-item">Новогиреево</label>
                        <label for="from-perovo" class="dropdown-item">Перово</label>
                        <label for="from-krylatskoe" class="dropdown-item">Крылатское</label>
                        <label for="from-molodezhnaya" class="dropdown-item">Молодёжная</label>
                    </div>
                    
                    <div class="stations-dropdown to-dropdown">
                        <label for="to-novokosino" class="dropdown-item">Новокосино</label>
                        <label for="to-novogireevo" class="dropdown-item">Новогиреево</label>
                        <label for="to-perovo" class="dropdown-item">Перово</label>
                        <label for="to-krylatskoe" class="dropdown-item">Крылатское</label>
                        <label for="to-molodezhnaya" class="dropdown-item">Молодёжная</label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Информация о маршруте -->
        <div class="route-info">
            <h2>Информация о маршруте</h2>
            <div class="info-content">
                <p>Выберите станции отправления и назначения</p>
            </div>
        </div>
    </div>
</body>
</html>
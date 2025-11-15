<?php
session_start();

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'event_organization');
define('DB_USER', 'root');
define('DB_PASS', '');

// Подключение к базе данных
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Создание недостающих таблиц если их нет
function createMissingTables($pdo) {
    $tables = [
        "CREATE TABLE IF NOT EXISTS contact_requests (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            subject VARCHAR(200) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('new', 'processed') DEFAULT 'new'
        )",
        
        "CREATE TABLE IF NOT EXISTS event_types (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL UNIQUE,
            description TEXT
        )",
        
        "INSERT IGNORE INTO event_types (name, description) VALUES 
        ('Конференция', 'Деловые встречи и обсуждения'),
        ('Семинар', 'Обучающие мероприятия'),
        ('Корпоратив', 'Корпоративные праздники'),
        ('Свадьба', 'Свадебные торжества'),
        ('Выставка', 'Выставочные мероприятия')"
    ];
    
    foreach ($tables as $sql) {
        try {
            $pdo->exec($sql);
        } catch (PDOException $e) {
            // Пропускаем ошибки для INSERT IGNORE
        }
    }
}

// Вызываем создание таблиц при подключении
createMissingTables($pdo);

// Функция для проверки авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Функция для проверки роли администратора
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>
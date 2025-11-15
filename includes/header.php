<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPro - Организация мероприятий</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="index.php">EventPro</a>
                </div>
                
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a href="events.php" class="nav-link">Мероприятия</a>
                    </li>
                    <li class="nav-item">
                        <a href="services.php" class="nav-link">Услуги</a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link">Контакты</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a href="profile.php" class="nav-link">Личный кабинет</a>
                        </li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item">
                                <a href="admin/index.php" class="nav-link">Админ-панель</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a href="logout.php" class="nav-link">Выйти</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="login.php" class="nav-link">Войти</a>
                        </li>
                        <li class="nav-item">
                            <a href="register.php" class="nav-link">Регистрация</a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h2>EventPro Admin</h2>
        <p>Панель управления</p>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <a href="index.php">📊 Дашборд</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'events.php' ? 'active' : ''; ?>">
                <a href="events.php">🎪 Мероприятия</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                <a href="users.php">👥 Пользователи</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
                <a href="services.php">🛠️ Услуги</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'suppliers.php' ? 'active' : ''; ?>">
                <a href="suppliers.php">🏢 Поставщики</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'views.php' ? 'active' : ''; ?>">
                <a href="views.php">📋 Представления</a>
            </li>
            <li>
                <a href="../index.php">🌐 На сайт</a>
            </li>
            <li>
                <a href="../logout.php">🚪 Выйти</a>
            </li>
        </ul>
    </nav>
</aside>
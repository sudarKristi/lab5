<?php
include 'includes/config.php';
include 'includes/header.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Получение данных пользователя
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch();

// Получение мероприятий пользователя
$events_stmt = $pdo->prepare("
    SELECT e.*, ep.registration_date 
    FROM events e 
    JOIN event_participants ep ON e.id = ep.event_id 
    WHERE ep.user_id = ? 
    ORDER BY e.event_date DESC
");
$events_stmt->execute([$user_id]);
$user_events = $events_stmt->fetchAll();

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Поле имя обязательно для заполнения";
    }
    
    if (!empty($phone) && !preg_match('/^\+7\d{10}$/', $phone)) {
        $errors[] = "Некорректный формат телефона";
    }
    
    if (empty($errors)) {
        $update_stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        if ($update_stmt->execute([$name, $phone, $user_id])) {
            $_SESSION['user_name'] = $name;
            $success = "Профиль успешно обновлен!";
            // Обновляем данные пользователя
            $user['name'] = $name;
            $user['phone'] = $phone;
        } else {
            $errors[] = "Ошибка при обновлении профиля";
        }
    }
}

// Обработка смены пароля
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors_password = [];
    
    if (!password_verify($current_password, $user['password'])) {
        $errors_password[] = "Текущий пароль неверен";
    }
    
    if (strlen($new_password) < 6) {
        $errors_password[] = "Новый пароль должен содержать минимум 6 символов";
    }
    
    if ($new_password !== $confirm_password) {
        $errors_password[] = "Пароли не совпадают";
    }
    
    if (empty($errors_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $password_stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($password_stmt->execute([$hashed_password, $user_id])) {
            $success_password = "Пароль успешно изменен!";
        } else {
            $errors_password[] = "Ошибка при изменении пароля";
        }
    }
}
?>

<section class="profile-page">
    <div class="container">
        <h1>Личный кабинет</h1>
        
        <div class="profile-content">
            <!-- Информация о пользователе -->
            <div class="profile-section">
                <h2>Мой профиль</h2>
                
                <?php if (isset($success)): ?>
                    <div class="success-message"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <?php foreach ($errors as $error): ?>
                            <p class="error"><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="profile-form">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <div class="form-group">
                        <label for="name">Имя:</label>
                        <input type="text" id="name" name="name" 
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        <small>Email нельзя изменить</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон:</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                               pattern="\+7\d{10}">
                    </div>
                    
                    <div class="form-group">
                        <label>Дата регистрации:</label>
                        <p><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></p>
                    </div>
                    
                    <button type="submit" class="btn-primary">Обновить профиль</button>
                </form>
            </div>
            
            <!-- Смена пароля -->
            <div class="profile-section">
                <h2>Смена пароля</h2>
                
                <?php if (isset($success_password)): ?>
                    <div class="success-message"><?php echo $success_password; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($errors_password)): ?>
                    <div class="error-messages">
                        <?php foreach ($errors_password as $error): ?>
                            <p class="error"><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="password-form">
                    <input type="hidden" name="change_password" value="1">
                    
                    <div class="form-group">
                        <label for="current_password">Текущий пароль:</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">Новый пароль:</label>
                        <input type="password" id="new_password" name="new_password" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Подтвердите новый пароль:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn-primary">Изменить пароль</button>
                </form>
            </div>
            
            <!-- Мои мероприятия -->
            <div class="profile-section">
                <h2>Мои мероприятия</h2>
                
                <?php if (count($user_events) > 0): ?>
                    <div class="user-events">
                        <?php foreach ($user_events as $event): ?>
                            <div class="user-event-card">
                                <div class="event-info">
                                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                    <p class="event-date">
                                        <strong>Дата:</strong> 
                                        <?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?>
                                    </p>
                                    <p class="event-location">
                                        <strong>Место:</strong> <?php echo htmlspecialchars($event['location']); ?>
                                    </p>
                                    <p class="registration-date">
                                        <strong>Дата регистрации:</strong> 
                                        <?php echo date('d.m.Y H:i', strtotime($event['registration_date'])); ?>
                                    </p>
                                </div>
                                
                                <div class="event-status">
                                    <?php if (strtotime($event['event_date']) > time()): ?>
                                        <span class="status upcoming">Предстоящее</span>
                                    <?php else: ?>
                                        <span class="status completed">Завершено</span>
                                    <?php endif; ?>
                                    
                                    <a href="event_details.php?id=<?php echo $event['id']; ?>" class="btn-secondary">
                                        Подробнее
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-events">
                        <p>Вы еще не зарегистрировались ни на одно мероприятие</p>
                        <a href="events.php" class="btn-primary">Посмотреть мероприятия</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
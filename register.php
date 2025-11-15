<?php
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Валидация
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Поле имя обязательно для заполнения";
    } elseif (strlen($name) < 2) {
        $errors[] = "Имя должно содержать минимум 2 символа";
    }
    
    if (empty($email)) {
        $errors[] = "Поле email обязательно для заполнения";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email";
    } else {
        // Проверка на уникальность email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким email уже существует";
        }
    }
    
    if (!empty($phone) && !preg_match('/^\+7\d{10}$/', $phone)) {
        $errors[] = "Некорректный формат телефона. Используйте формат: +79991234567";
    }
    
    if (empty($password)) {
        $errors[] = "Поле пароль обязательно для заполнения";
    } elseif (strlen($password) < 6) {
        $errors[] = "Пароль должен содержать минимум 6 символов";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Пароли не совпадают";
    }
    
    if (empty($errors)) {
        // Регистрация пользователя
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$name, $email, $phone, $hashed_password])) {
            $_SESSION['success'] = "Регистрация прошла успешно! Теперь вы можете войти.";
            header('Location: login.php');
            exit;
        } else {
            $errors[] = "Ошибка при регистрации. Попробуйте еще раз.";
        }
    }
}

include 'includes/header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-form">
            <h2>Регистрация</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="error-messages">
                    <?php foreach ($errors as $error): ?>
                        <p class="error"><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm">
                <div class="form-group">
                    <label for="name">Имя:</label>
                    <input type="text" id="name" name="name" required
                           pattern="[A-Za-zА-Яа-яЁё\s]{2,50}"
                           title="Имя должно содержать только буквы и пробелы (2-50 символов)">
                    <span class="error-hint" id="nameError"></span>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required
                           pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                           title="Введите корректный email адрес">
                    <span class="error-hint" id="emailError"></span>
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон:</label>
                    <input type="tel" id="phone" name="phone"
                           pattern="\+7\d{10}"
                           title="Формат: +79991234567">
                    <span class="error-hint" id="phoneError"></span>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" required
                           minlength="6"
                           title="Пароль должен содержать минимум 6 символов">
                    <span class="error-hint" id="passwordError"></span>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <span class="error-hint" id="confirmPasswordError"></span>
                </div>
                
                <button type="submit" class="btn-primary">Зарегистрироваться</button>
            </form>
            
            <p class="auth-link">
                Уже есть аккаунт? <a href="login.php">Войдите</a>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
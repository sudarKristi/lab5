    <?php
    // Функции аутентификации

    function login($email, $password, $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        
        return false;
    }

    function register($name, $email, $phone, $password, $pdo) {
        // Проверка на существование пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            return false; // Пользователь уже существует
        }
        
        // Регистрация нового пользователя
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        
        return $stmt->execute([$name, $email, $phone, $hashed_password]);
    }

    function logout() {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    function requireAuth() {
        if (!isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    function requireAdmin() {
        if (!isAdmin()) {
            header('Location: ../index.php');
            exit;
        }
    }
    ?>
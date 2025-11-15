<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_user'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $password, $role])) {
            $_SESSION['success'] = "Пользователь успешно добавлен!";
        } else {
            $_SESSION['error'] = "Ошибка при добавлении пользователя!";
        }
    }
    
    if (isset($_POST['edit_user'])) {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $role = $_POST['role'];
        
        $sql = "UPDATE users SET name = ?, email = ?, phone = ?, role = ?";
        $params = [$name, $email, $phone, $role];
        
        if (!empty($_POST['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            $_SESSION['success'] = "Пользователь успешно обновлен!";
        } else {
            $_SESSION['error'] = "Ошибка при обновлении пользователя!";
        }
    }
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND id != ?");
    if ($stmt->execute([$id, $_SESSION['user_id']])) {
        $_SESSION['success'] = "Пользователь успешно удален!";
    } else {
        $_SESSION['error'] = "Нельзя удалить самого себя!";
    }
}

// Получение пользователей
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - EventPro Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <header class="admin-header">
                <h1>👥 Управление пользователями</h1>
                <button class="btn-add" onclick="openModal('addUserModal')">➕ Добавить пользователя</button>
            </header>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-messages">
                    <p class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
                </div>
            <?php endif; ?>

            <div class="admin-section">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                            <td>
                                <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                    <?php echo $user['role'] === 'admin' ? '👑 Админ' : '👤 Пользователь'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <button class="btn-edit" onclick="editUser(<?php echo $user['id']; ?>)">✏️ Редактировать</button>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn-delete" 
                                       onclick="return confirm('Вы уверены, что хотите удалить этого пользователя?')">🗑️ Удалить</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Модальное окно добавления пользователя -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addUserModal')">&times;</span>
            <h2>➕ Добавить пользователя</h2>
            <form method="POST">
                <input type="hidden" name="add_user" value="1">
                
                <div class="form-group">
                    <label for="name">Имя:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон:</label>
                    <input type="tel" id="phone" name="phone" pattern="\+7\d{10}">
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="role">Роль:</label>
                    <select id="role" name="role" required>
                        <option value="user">👤 Пользователь</option>
                        <option value="admin">👑 Администратор</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-primary">Добавить</button>
            </form>
        </div>
    </div>

    <!-- Модальное окно редактирования пользователя -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editUserModal')">&times;</span>
            <h2>✏️ Редактировать пользователя</h2>
            <form method="POST">
                <input type="hidden" name="edit_user" value="1">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-group">
                    <label for="edit_name">Имя:</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_email">Email:</label>
                    <input type="email" id="edit_email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_phone">Телефон:</label>
                    <input type="tel" id="edit_phone" name="phone" pattern="\+7\d{10}">
                </div>
                
                <div class="form-group">
                    <label for="edit_password">Новый пароль (оставьте пустым, чтобы не менять):</label>
                    <input type="password" id="edit_password" name="password" minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="edit_role">Роль:</label>
                    <select id="edit_role" name="role" required>
                        <option value="user">👤 Пользователь</option>
                        <option value="admin">👑 Администратор</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-primary">Сохранить</button>
            </form>
        </div>
    </div>

    <script>
    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
    
    function editUser(userId) {
        fetch('get_user.php?id=' + userId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('edit_id').value = data.user.id;
                    document.getElementById('edit_name').value = data.user.name;
                    document.getElementById('edit_email').value = data.user.email;
                    document.getElementById('edit_phone').value = data.user.phone || '';
                    document.getElementById('edit_role').value = data.user.role;
                    
                    openModal('editUserModal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при загрузке данных пользователя');
            });
    }
    
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
    </script>
</body>
</html>
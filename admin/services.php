<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_service'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        
        $stmt = $pdo->prepare("INSERT INTO services (name, description, price) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $description, $price])) {
            $_SESSION['success'] = "Услуга успешно добавлена!";
        } else {
            $_SESSION['error'] = "Ошибка при добавлении услуги!";
        }
    }
    
    if (isset($_POST['edit_service'])) {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        
        $stmt = $pdo->prepare("UPDATE services SET name = ?, description = ?, price = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $id])) {
            $_SESSION['success'] = "Услуга успешно обновлена!";
        } else {
            $_SESSION['error'] = "Ошибка при обновлении услуги!";
        }
    }
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "Услуга успешно удалена!";
    } else {
        $_SESSION['error'] = "Ошибка при удалении услуги!";
    }
}

// Получение услуг
$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление услугами - EventPro Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <header class="admin-header">
                <h1>🛠️ Управление услугами</h1>
                <button class="btn-add" onclick="openModal('addServiceModal')">➕ Добавить услугу</button>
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
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Цена</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?php echo $service['id']; ?></td>
                            <td><?php echo htmlspecialchars($service['name']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($service['description'])); ?></td>
                            <td><?php echo number_format($service['price'], 0, ',', ' '); ?> ₽</td>
                            <td>
                                <button class="btn-edit" onclick="editService(<?php echo $service['id']; ?>)">✏️ Редактировать</button>
                                <a href="services.php?delete=<?php echo $service['id']; ?>" class="btn-delete" 
                                   onclick="return confirm('Вы уверены, что хотите удалить эту услугу?')">🗑️ Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Модальные окна для услуг -->
    <div id="addServiceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addServiceModal')">&times;</span>
            <h2>➕ Добавить услугу</h2>
            <form method="POST">
                <input type="hidden" name="add_service" value="1">
                
                <div class="form-group">
                    <label for="name">Название услуги:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Описание:</label>
                    <textarea id="description" name="description" rows="4" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price">Цена (руб.):</label>
                    <input type="number" id="price" name="price" required min="0" step="1000">
                </div>
                
                <button type="submit" class="btn-primary">Добавить</button>
            </form>
        </div>
    </div>

    <div id="editServiceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editServiceModal')">&times;</span>
            <h2>✏️ Редактировать услугу</h2>
            <form method="POST">
                <input type="hidden" name="edit_service" value="1">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-group">
                    <label for="edit_name">Название услуги:</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Описание:</label>
                    <textarea id="edit_description" name="description" rows="4" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_price">Цена (руб.):</label>
                    <input type="number" id="edit_price" name="price" required min="0" step="1000">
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
    
    function editService(serviceId) {
        fetch('get_service.php?id=' + serviceId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('edit_id').value = data.service.id;
                    document.getElementById('edit_name').value = data.service.name;
                    document.getElementById('edit_description').value = data.service.description;
                    document.getElementById('edit_price').value = data.service.price;
                    
                    openModal('editServiceModal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при загрузке данных услуги');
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
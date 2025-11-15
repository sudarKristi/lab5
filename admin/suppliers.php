<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_supplier'])) {
        $name = trim($_POST['name']);
        $contact_person = trim($_POST['contact_person']);
        $phone = trim($_POST['phone']);
        $services_provided = trim($_POST['services_provided']);
        
        $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact_person, phone, services_provided) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $contact_person, $phone, $services_provided])) {
            $_SESSION['success'] = "Поставщик успешно добавлен!";
        } else {
            $_SESSION['error'] = "Ошибка при добавлении поставщика!";
        }
    }
    
    if (isset($_POST['edit_supplier'])) {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $contact_person = trim($_POST['contact_person']);
        $phone = trim($_POST['phone']);
        $services_provided = trim($_POST['services_provided']);
        
        $stmt = $pdo->prepare("UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, services_provided = ? WHERE id = ?");
        if ($stmt->execute([$name, $contact_person, $phone, $services_provided, $id])) {
            $_SESSION['success'] = "Поставщик успешно обновлен!";
        } else {
            $_SESSION['error'] = "Ошибка при обновлении поставщика!";
        }
    }
    
    header('Location: suppliers.php');
    exit;
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "Поставщик успешно удален!";
    } else {
        $_SESSION['error'] = "Ошибка при удалении поставщика!";
    }
    header('Location: suppliers.php');
    exit;
}

// Получение поставщиков
$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление поставщиками - EventPro Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <header class="admin-header">
                <h1>🏢 Управление поставщиками</h1>
                <button class="btn-add" onclick="openModal('addSupplierModal')">➕ Добавить поставщика</button>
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
                            <th>Контактное лицо</th>
                            <th>Телефон</th>
                            <th>Услуги</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($suppliers) > 0): ?>
                            <?php foreach ($suppliers as $supplier): ?>
                            <tr>
                                <td><?php echo $supplier['id']; ?></td>
                                <td><?php echo htmlspecialchars($supplier['name']); ?></td>
                                <td><?php echo htmlspecialchars($supplier['contact_person']); ?></td>
                                <td><?php echo htmlspecialchars($supplier['phone']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($supplier['services_provided'])); ?></td>
                                <td>
                                    <button class="btn-edit" onclick="editSupplier(<?php echo $supplier['id']; ?>)">✏️ Редактировать</button>
                                    <a href="suppliers.php?delete=<?php echo $supplier['id']; ?>" class="btn-delete" 
                                       onclick="return confirm('Вы уверены, что хотите удалить этого поставщика?')">🗑️ Удалить</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Нет поставщиков</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Модальные окна для поставщиков -->
    <div id="addSupplierModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addSupplierModal')">&times;</span>
            <h2>➕ Добавить поставщика</h2>
            <form method="POST">
                <input type="hidden" name="add_supplier" value="1">
                
                <div class="form-group">
                    <label for="name">Название компании:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="contact_person">Контактное лицо:</label>
                    <input type="text" id="contact_person" name="contact_person" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон:</label>
                    <input type="tel" id="phone" name="phone" pattern="\+7\d{10}" required>
                </div>
                
                <div class="form-group">
                    <label for="services_provided">Предоставляемые услуги:</label>
                    <textarea id="services_provided" name="services_provided" rows="4" required></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Добавить</button>
            </form>
        </div>
    </div>

    <div id="editSupplierModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editSupplierModal')">&times;</span>
            <h2>✏️ Редактировать поставщика</h2>
            <form method="POST">
                <input type="hidden" name="edit_supplier" value="1">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-group">
                    <label for="edit_name">Название компании:</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_contact_person">Контактное лицо:</label>
                    <input type="text" id="edit_contact_person" name="contact_person" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_phone">Телефон:</label>
                    <input type="tel" id="edit_phone" name="phone" pattern="\+7\d{10}" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_services_provided">Предоставляемые услуги:</label>
                    <textarea id="edit_services_provided" name="services_provided" rows="4" required></textarea>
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
    
    function editSupplier(supplierId) {
        fetch('get_supplier.php?id=' + supplierId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('edit_id').value = data.supplier.id;
                    document.getElementById('edit_name').value = data.supplier.name;
                    document.getElementById('edit_contact_person').value = data.supplier.contact_person;
                    document.getElementById('edit_phone').value = data.supplier.phone;
                    document.getElementById('edit_services_provided').value = data.supplier.services_provided;
                    
                    openModal('editSupplierModal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при загрузке данных поставщика');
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
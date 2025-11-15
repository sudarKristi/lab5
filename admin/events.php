<?php
include '../includes/config.php';

// Проверка прав администратора
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_event'])) {
        $title = trim($_POST['title']);
        $type_id = $_POST['type_id'];
        $event_date = $_POST['event_date'];
        $location = trim($_POST['location']);
        $budget = $_POST['budget'] ?: null;
        $max_participants = $_POST['max_participants'];
        $description = trim($_POST['description']);
        
        $stmt = $pdo->prepare("INSERT INTO events (title, type_id, event_date, location, budget, max_participants, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $type_id, $event_date, $location, $budget, $max_participants, $description])) {
            $_SESSION['success'] = "Мероприятие успешно добавлено!";
        } else {
            $_SESSION['error'] = "Ошибка при добавлении мероприятия!";
        }
        header('Location: events.php');
        exit;
    }
    
    if (isset($_POST['edit_event'])) {
        $id = $_POST['id'];
        $title = trim($_POST['title']);
        $type_id = $_POST['type_id'];
        $event_date = $_POST['event_date'];
        $location = trim($_POST['location']);
        $budget = $_POST['budget'] ?: null;
        $max_participants = $_POST['max_participants'];
        $description = trim($_POST['description']);
        
        $stmt = $pdo->prepare("UPDATE events SET title = ?, type_id = ?, event_date = ?, location = ?, budget = ?, max_participants = ?, description = ? WHERE id = ?");
        if ($stmt->execute([$title, $type_id, $event_date, $location, $budget, $max_participants, $description, $id])) {
            $_SESSION['success'] = "Мероприятие успешно обновлено!";
        } else {
            $_SESSION['error'] = "Ошибка при обновлении мероприятия!";
        }
        header('Location: events.php');
        exit;
    }
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "Мероприятие успешно удалено!";
    } else {
        $_SESSION['error'] = "Ошибка при удалении мероприятия!";
    }
    header('Location: events.php');
    exit;
}

// Получение мероприятий для отображения
$events = $pdo->query("
    SELECT e.*, et.name as type_name,
           (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id) as participants_count
    FROM events e 
    LEFT JOIN event_types et ON e.type_id = et.id 
    ORDER BY e.event_date DESC
")->fetchAll();

// Получение типов мероприятий
$event_types = $pdo->query("SELECT * FROM event_types")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление мероприятиями - EventPro Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <header class="admin-header">
                <h1>Управление мероприятиями</h1>
                <button class="btn-add" onclick="openModal('addEventModal')">Добавить мероприятие</button>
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
                            <th>Тип</th>
                            <th>Дата</th>
                            <th>Место</th>
                            <th>Участники</th>
                            <th>Бюджет</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($events) > 0): ?>
                            <?php foreach ($events as $event): ?>
                            <tr>
                                <td><?php echo $event['id']; ?></td>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><?php echo $event['type_name']; ?></td>
                                <td><?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars($event['location']); ?></td>
                                <td><?php echo $event['participants_count']; ?>/<?php echo $event['max_participants']; ?></td>
                                <td><?php echo $event['budget'] ? number_format($event['budget'], 0, ',', ' ') . ' руб.' : '-'; ?></td>
                                <td>
                                    <button class="btn-edit" onclick="editEvent(<?php echo $event['id']; ?>)">Редактировать</button>
                                    <a href="events.php?delete=<?php echo $event['id']; ?>" class="btn-delete" 
                                       onclick="return confirm('Вы уверены, что хотите удалить это мероприятие?')">Удалить</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">Нет мероприятий</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Модальное окно добавления мероприятия -->
    <div id="addEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addEventModal')">&times;</span>
            <h2>Добавить мероприятие</h2>
            <form method="POST">
                <input type="hidden" name="add_event" value="1">
                
                <div class="form-group">
                    <label for="title">Название мероприятия:</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="type_id">Тип мероприятия:</label>
                    <select id="type_id" name="type_id" required>
                        <option value="">Выберите тип</option>
                        <?php foreach ($event_types as $type): ?>
                            <option value="<?php echo $type['id']; ?>"><?php echo $type['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="event_date">Дата и время:</label>
                    <input type="datetime-local" id="event_date" name="event_date" required>
                </div>
                
                <div class="form-group">
                    <label for="location">Место проведения:</label>
                    <input type="text" id="location" name="location" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="budget">Бюджет (руб.):</label>
                        <input type="number" id="budget" name="budget" min="0" step="1000">
                    </div>
                    
                    <div class="form-group">
                        <label for="max_participants">Макс. участников:</label>
                        <input type="number" id="max_participants" name="max_participants" required min="1">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Описание:</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Добавить</button>
            </form>
        </div>
    </div>

    <!-- Модальное окно редактирования мероприятия -->
    <div id="editEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editEventModal')">&times;</span>
            <h2>Редактировать мероприятие</h2>
            <form method="POST">
                <input type="hidden" name="edit_event" value="1">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-group">
                    <label for="edit_title">Название мероприятия:</label>
                    <input type="text" id="edit_title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_type_id">Тип мероприятия:</label>
                    <select id="edit_type_id" name="type_id" required>
                        <?php foreach ($event_types as $type): ?>
                            <option value="<?php echo $type['id']; ?>"><?php echo $type['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_event_date">Дата и время:</label>
                    <input type="datetime-local" id="edit_event_date" name="event_date" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_location">Место проведения:</label>
                    <input type="text" id="edit_location" name="location" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_budget">Бюджет (руб.):</label>
                        <input type="number" id="edit_budget" name="budget" min="0" step="1000">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_max_participants">Макс. участников:</label>
                        <input type="number" id="edit_max_participants" name="max_participants" required min="1">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Описание:</label>
                    <textarea id="edit_description" name="description" rows="4"></textarea>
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
    
    function editEvent(eventId) {
        // AJAX запрос для получения данных мероприятия
        fetch('get_event.php?id=' + eventId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('edit_id').value = data.event.id;
                    document.getElementById('edit_title').value = data.event.title;
                    document.getElementById('edit_type_id').value = data.event.type_id;
                    document.getElementById('edit_event_date').value = data.event.event_date.replace(' ', 'T');
                    document.getElementById('edit_location').value = data.event.location;
                    document.getElementById('edit_budget').value = data.event.budget || '';
                    document.getElementById('edit_max_participants').value = data.event.max_participants;
                    document.getElementById('edit_description').value = data.event.description || '';
                    
                    openModal('editEventModal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при загрузке данных мероприятия');
            });
    }
    
    // Закрытие модальных окон при клике вне их
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
    </script>
</body>
</html>
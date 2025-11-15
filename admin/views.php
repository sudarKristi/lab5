
<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Список представлений с указанием базовых таблиц
$views = [
    'view_conferences' => ['name' => 'Конференции', 'table' => 'events'],
    'view_events_conference_hall_a' => ['name' => 'Мероприятия в Конференц-зале А', 'table' => 'events'],
    'view_events_sorted_by_date' => ['name' => 'Мероприятия по дате', 'table' => 'events'],
    'view_popular_events' => ['name' => 'Популярные мероприятия', 'table' => 'events'],
    'view_events_next_week' => ['name' => 'Мероприятия на неделе', 'table' => 'events'],
    'view_event_participants' => ['name' => 'Участники мероприятий', 'table' => 'event_participants'],
    'view_events_above_average' => ['name' => 'Мероприятия выше среднего', 'table' => 'events'],
    'view_events_few_spots' => ['name' => 'Мероприятия с малым количеством мест', 'table' => 'events'],
    'view_high_budget_events' => ['name' => 'Высокобюджетные мероприятия', 'table' => 'events'],
    'view_events_starting_soon' => ['name' => 'Мероприятия начинающиеся скоро', 'table' => 'events'],
    'view_events_with_services_summary' => ['name' => 'Мероприятия с услугами', 'table' => 'events'],
    'view_user_activity_stats' => ['name' => 'Статистика пользователей', 'table' => 'users'],
    'view_supplier_usage' => ['name' => 'Использование поставщиков', 'table' => 'suppliers'],
    'view_reviews_detailed' => ['name' => 'Детальные отзывы', 'table' => 'reviews'],
    'view_popular_services' => ['name' => 'Популярные услуги', 'table' => 'services']
];

// Получение данных выбранного представления
$selected_view = $_GET['view'] ?? 'view_conferences';
$view_data = [];
$editable_columns = [];
$primary_key = 'id';
$base_table = '';

if (array_key_exists($selected_view, $views)) {
    try {
        $view_data = $pdo->query("SELECT * FROM $selected_view LIMIT 100")->fetchAll();
        $base_table = $views[$selected_view]['table'];
        
        // Получаем структуру базовой таблицы для определения редактируемых полей
        $table_structure = $pdo->query("DESCRIBE $base_table")->fetchAll(PDO::FETCH_COLUMN);
        
        // Определяем редактируемые колонки
        if (!empty($view_data)) {
            $first_row = $view_data[0];
            foreach (array_keys($first_row) as $column) {
                // Проверяем, существует ли колонка в базовой таблице и не является ли вычисляемой
                if (in_array($column, $table_structure)) {
                    // Исключаем определенные колонки
                    $excluded_columns = ['created_at', 'updated_at', 'password'];
                    if (!in_array($column, $excluded_columns)) {
                        $editable_columns[] = $column;
                    }
                }
            }
        }
        
        // Определяем первичный ключ
        if (in_array('id', array_keys($first_row))) {
            $primary_key = 'id';
        } elseif (in_array('event_id', array_keys($first_row))) {
            $primary_key = 'event_id';
        } elseif (in_array('user_id', array_keys($first_row))) {
            $primary_key = 'user_id';
        } elseif (in_array('supplier_id', array_keys($first_row))) {
            $primary_key = 'supplier_id';
        } elseif (in_array('service_id', array_keys($first_row))) {
            $primary_key = 'service_id';
        }
        
    } catch (Exception $e) {
        $error = "Ошибка загрузки представления: " . $e->getMessage();
    }
}

// Обработка обновления данных
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_view_data'])) {
    $view_name = $_POST['view_name'];
    $record_id = $_POST['record_id'];
    $column_name = $_POST['column_name'];
    $new_value = trim($_POST['new_value']);
    
    if (!array_key_exists($view_name, $views)) {
        $_SESSION['error'] = "Неизвестное представление!";
        header("Location: views.php?view=$view_name");
        exit;
    }
    
    $base_table = $views[$view_name]['table'];
    
    try {
        // Проверяем, существует ли колонка в базовой таблице
        $stmt = $pdo->prepare("SHOW COLUMNS FROM $base_table LIKE ?");
        $stmt->execute([$column_name]);
        $column_exists = $stmt->fetch();
        
        if (!$column_exists) {
            $_SESSION['error'] = "Колонка '$column_name' не существует в таблице '$base_table'!";
            header("Location: views.php?view=$view_name");
            exit;
        }
        
        // Обновляем данные
        $stmt = $pdo->prepare("UPDATE $base_table SET $column_name = ? WHERE id = ?");
        if ($stmt->execute([$new_value, $record_id])) {
            $_SESSION['success'] = "Данные успешно обновлены!";
        } else {
            $_SESSION['error'] = "Ошибка при обновлении данных!";
        }
        
        header("Location: views.php?view=$view_name");
        exit;
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Ошибка: " . $e->getMessage();
        header("Location: views.php?view=$view_name");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление представлениями - EventPro Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
    .editable-cell {
        position: relative;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .editable-cell:hover {
        background-color: #f0f8ff !important;
    }
    .editable-cell.editing {
        background-color: #fff3cd !important;
        padding: 0 !important;
    }
    .edit-input {
        width: 100%;
        padding: 8px;
        border: 2px solid #007bff;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
    }
    .edit-actions {
        margin-top: 5px;
        display: flex;
        gap: 5px;
    }
    .btn-save, .btn-cancel {
        padding: 4px 12px;
        border: none;
        border-radius: 3px;
        cursor: pointer;
        font-size: 12px;
    }
    .btn-save {
        background-color: #28a745;
        color: white;
    }
    .btn-save:hover {
        background-color: #218838;
    }
    .btn-cancel {
        background-color: #dc3545;
        color: white;
    }
    .btn-cancel:hover {
        background-color: #c82333;
    }
    .edit-info {
        background-color: #e7f3ff;
        padding: 10px;
        border-radius: 5px;
        margin: 10px 0;
    }
    .table-container {
        overflow-x: auto;
    }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <header class="admin-header">
                <h1>📋 Управление представлениями</h1>
                <?php if (!empty($editable_columns)): ?>
                    <div class="edit-info">
                        <small>💡 <strong>Режим редактирования включен</strong>. Для редактирования кликните на ячейку в зеленых колонках.</small>
                        <br>
                        <small>🔄 Базовая таблица: <strong><?php echo $base_table; ?></strong></small>
                    </div>
                <?php endif; ?>
            </header>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-messages">
                    <p class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="error-messages">
                    <p class="error"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <div class="admin-section">
                <div class="view-selector">
                    <label for="view_select">Выберите представление:</label>
                    <select id="view_select" onchange="location = 'views.php?view=' + this.value;">
                        <?php foreach ($views as $key => $view_info): ?>
                            <option value="<?php echo $key; ?>" <?php echo $selected_view == $key ? 'selected' : ''; ?>>
                                <?php echo $view_info['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="view-content">
                    <h2><?php echo $views[$selected_view]['name']; ?></h2>
                    
                    <?php if (!empty($view_data)): ?>
                        <div class="table-container">
                            <table class="data-table" id="viewTable">
                                <thead>
                                    <tr>
                                        <?php foreach (array_keys($view_data[0]) as $column): ?>
                                            <th style="<?php echo in_array($column, $editable_columns) ? 'background-color: #e8f5e8;' : ''; ?>">
                                                <?php echo htmlspecialchars($column); ?>
                                                <?php if (in_array($column, $editable_columns)): ?>
                                                    <br><small style="color: #28a745;">✏️ редактируемая</small>
                                                <?php endif; ?>
                                            </th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($view_data as $row): ?>
                                        <tr data-id="<?php echo $row[$primary_key]; ?>">
                                            <?php foreach ($row as $column => $value): ?>
                                                <td class="<?php echo in_array($column, $editable_columns) ? 'editable-cell' : ''; ?>" 
                                                    data-column="<?php echo $column; ?>"
                                                    data-original-value="<?php echo htmlspecialchars($value ?? ''); ?>"
                                                    style="<?php echo in_array($column, $editable_columns) ? 'background-color: #f8fff8;' : ''; ?>">
                                                    <?php 
                                                    if (is_numeric($value) && strlen($value) > 6) {
                                                        echo number_format($value, 0, ',', ' ');
                                                    } else {
                                                        echo htmlspecialchars($value ?? '');
                                                    }
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="view-stats">
                            <p>Найдено записей: <?php echo count($view_data); ?></p>
                            <?php if (!empty($editable_columns)): ?>
                                <p>Редактируемых колонок: <?php echo count($editable_columns); ?> (зеленые колонки)</p>
                                <p>Первичный ключ: <strong><?php echo $primary_key; ?></strong></p>
                            <?php else: ?>
                                <p style="color: #dc3545;">⚠️ Это представление доступно только для чтения</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p>Нет данных для отображения</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Форма для редактирования -->
    <form id="editForm" method="POST" style="display: none;">
        <input type="hidden" name="update_view_data" value="1">
        <input type="hidden" name="view_name" id="editViewName" value="<?php echo $selected_view; ?>">
        <input type="hidden" name="record_id" id="editRecordId">
        <input type="hidden" name="column_name" id="editColumnName">
        <input type="hidden" name="new_value" id="editNewValue">
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const editableCells = document.querySelectorAll('.editable-cell');
        
        editableCells.forEach(cell => {
            cell.addEventListener('click', function(e) {
                // Проверяем, не редактируется ли уже эта ячейка
                if (this.classList.contains('editing')) {
                    return;
                }
                
                const row = this.parentElement;
                const recordId = row.getAttribute('data-id');
                const columnName = this.getAttribute('data-column');
                const originalValue = this.getAttribute('data-original-value');
                
                // Сохраняем текущее содержимое
                const currentContent = this.innerHTML;
                
                // Помечаем ячейку как редактируемую
                this.classList.add('editing');
                
                // Создаем input для редактирования
                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'edit-input';
                input.value = originalValue;
                
                // Очищаем ячейку и добавляем input
                this.innerHTML = '';
                this.appendChild(input);
                input.focus();
                input.select();
                
                // Создаем кнопки действий
                const actions = document.createElement('div');
                actions.className = 'edit-actions';
                
                const saveBtn = document.createElement('button');
                saveBtn.type = 'button';
                saveBtn.className = 'btn-save';
                saveBtn.textContent = 'Сохранить';
                
                const cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.className = 'btn-cancel';
                cancelBtn.textContent = 'Отмена';
                
                actions.appendChild(saveBtn);
                actions.appendChild(cancelBtn);
                this.appendChild(actions);
                
                // Функция восстановления оригинального состояния
                const restoreCell = () => {
                    this.classList.remove('editing');
                    this.innerHTML = currentContent;
                };
                
                // Обработчик сохранения
                saveBtn.addEventListener('click', function() {
                    const newValue = input.value.trim();
                    
                    if (newValue !== originalValue) {
                        // Показываем индикатор загрузки
                        saveBtn.textContent = 'Сохранение...';
                        saveBtn.disabled = true;
                        
                        // Отправляем форму
                        document.getElementById('editRecordId').value = recordId;
                        document.getElementById('editColumnName').value = columnName;
                        document.getElementById('editNewValue').value = newValue;
                        document.getElementById('editForm').submit();
                    } else {
                        restoreCell();
                    }
                });
                
                // Обработчик отмены
                cancelBtn.addEventListener('click', function() {
                    restoreCell();
                });
                
                // Сохранение по Enter
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        saveBtn.click();
                    }
                });
                
                // Отмена по Escape
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        cancelBtn.click();
                    }
                });
                
                // Закрытие при клике вне ячейки
                const closeOnClickOutside = (e) => {
                    if (!cell.contains(e.target)) {
                        cancelBtn.click();
                        document.removeEventListener('click', closeOnClickOutside);
                    }
                };
                
                setTimeout(() => {
                    document.addEventListener('click', closeOnClickOutside);
                }, 100);
            });
        });
    });
    </script>
</body>
</html>

<?php
include 'includes/config.php';
include 'includes/header.php';

// Получение параметров фильтрации
$type_filter = $_GET['type'] ?? '';
$location_filter = $_GET['location'] ?? '';
$date_filter = $_GET['date'] ?? '';

// Базовый запрос
$sql = "SELECT e.*, et.name as type_name, 
               (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id) as participants_count
        FROM events e 
        LEFT JOIN event_types et ON e.type_id = et.id 
        WHERE e.event_date > NOW()";

$params = [];

// Применение фильтров
if (!empty($type_filter)) {
    $sql .= " AND et.name = ?";
    $params[] = $type_filter;
}

if (!empty($location_filter)) {
    $sql .= " AND e.location LIKE ?";
    $params[] = "%$location_filter%";
}

if (!empty($date_filter)) {
    $sql .= " AND DATE(e.event_date) = ?";
    $params[] = $date_filter;
}

$sql .= " ORDER BY e.event_date ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Получение типов мероприятий для фильтра
$event_types = $pdo->query("SELECT DISTINCT name FROM event_types")->fetchAll();
?>

<section class="events-page">
    <div class="container">
        <h1>Наши мероприятия</h1>
        
        <!-- Фильтры -->
        <div class="filters">
            <form method="GET" class="filter-form">
                <div class="filter-group">
                    <label for="type">Тип мероприятия:</label>
                    <select name="type" id="type">
                        <option value="">Все типы</option>
                        <?php foreach ($event_types as $type): ?>
                            <option value="<?php echo $type['name']; ?>" 
                                <?php echo ($type_filter == $type['name']) ? 'selected' : ''; ?>>
                                <?php echo $type['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="location">Место проведения:</label>
                    <input type="text" name="location" id="location" 
                           value="<?php echo htmlspecialchars($location_filter); ?>" 
                           placeholder="Введите место проведения">
                </div>
                
                <div class="filter-group">
                    <label for="date">Дата мероприятия:</label>
                    <input type="date" name="date" id="date" value="<?php echo $date_filter; ?>">
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn-primary">Применить фильтры</button>
                    <a href="events.php" class="btn-secondary">Сбросить</a>
                </div>
            </form>
        </div>

        <!-- Список мероприятий -->
        <div class="events-grid">
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
                    <div class="event-card">
                        <div class="event-header">
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                            <span class="event-type"><?php echo $event['type_name']; ?></span>
                        </div>
                        
                        <div class="event-details">
                            <p class="event-date">
                                <strong>📅 Дата:</strong> 
                                <?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?>
                            </p>
                            <p class="event-location">
                                <strong>📍 Место:</strong> <?php echo htmlspecialchars($event['location']); ?>
                            </p>
                            <p class="event-participants">
                                <strong>👥 Участников:</strong> 
                                <span class="participants-count"><?php echo $event['participants_count']; ?></span>
                                / 
                                <span class="max-participants"><?php echo $event['max_participants']; ?></span>
                            </p>
                            <?php if ($event['budget']): ?>
                                <p class="event-budget">
                                    <strong>💰 Бюджет:</strong> 
                                    <?php echo number_format($event['budget'], 0, ',', ' '); ?> руб.
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="event-description">
                            <?php 
                            $description = htmlspecialchars($event['description']);
                            if (strlen($description) > 150) {
                                echo substr($description, 0, 150) . '...';
                            } else {
                                echo $description;
                            }
                            ?>
                        </div>
                        
                        <div class="event-actions">
                            <?php if (isLoggedIn()): ?>
                                <?php
                                // Проверяем, зарегистрирован ли пользователь на мероприятие
                                $check_stmt = $pdo->prepare("SELECT id FROM event_participants WHERE event_id = ? AND user_id = ?");
                                $check_stmt->execute([$event['id'], $_SESSION['user_id']]);
                                $is_registered = $check_stmt->fetch();
                                ?>
                                
                                <?php if ($is_registered): ?>
                                    <button class="btn-success" disabled>✅ Вы зарегистрированы</button>
                                <?php elseif ($event['participants_count'] < $event['max_participants']): ?>
                                    <button class="btn-primary register-btn" 
                                            data-event-id="<?php echo $event['id']; ?>"
                                            data-event-title="<?php echo htmlspecialchars($event['title']); ?>">
                                        📝 Зарегистрироваться
                                    </button>
                                <?php else: ?>
                                    <button class="btn-disabled" disabled>❌ Мест нет</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="login.php" class="btn-primary">🔑 Войдите для регистрации</a>
                            <?php endif; ?>
                            
                            <a href="event_details.php?id=<?php echo $event['id']; ?>" class="btn-secondary">
                                🔍 Подробнее
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-events">
                    <h3>Мероприятий не найдено</h3>
                    <p>Попробуйте изменить параметры фильтрации</p>
                    <a href="events.php" class="btn-primary">Показать все мероприятия</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Модальное окно регистрации -->
<div id="registrationModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div id="registrationForm">
            <h2>Регистрация на мероприятие</h2>
            <form id="registerEventForm">
                <input type="hidden" id="eventId" name="event_id">
                
                <div class="form-group">
                    <label for="userName">Ваше имя:</label>
                    <input type="text" id="userName" name="name" required 
                           value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_name']) : ''; ?>" 
                           readonly>
                </div>
                
                <div class="form-group">
                    <label for="userEmail">Email:</label>
                    <input type="email" id="userEmail" name="email" required
                           value="<?php echo isLoggedIn() ? '' : ''; ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="userPhone">Телефон:</label>
                    <input type="tel" id="userPhone" name="phone" required 
                           pattern="\+7\d{10}">
                </div>
                
                <div class="form-group">
                    <label for="specialRequests">Особые пожелания:</label>
                    <textarea id="specialRequests" name="special_requests" rows="4" 
                              placeholder="Укажите особые пожелания или диетические ограничения..."></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Подтвердить регистрацию</button>
            </form>
        </div>
        
        <div id="registrationSuccess" style="display: none;">
            <div class="registration-success">
                <h3>✅ Регистрация успешна!</h3>
                <p>Вы успешно зарегистрировались на мероприятие <strong id="successEventTitle"></strong></p>
                <p>Мы отправили подтверждение на вашу почту.</p>
                <button class="btn-primary" onclick="closeRegistrationModal()">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<script>
// Обработка регистрации на мероприятие
document.querySelectorAll('.register-btn').forEach(button => {
    button.addEventListener('click', function() {
        const eventId = this.getAttribute('data-event-id');
        const eventTitle = this.getAttribute('data-event-title');
        
        document.getElementById('eventId').value = eventId;
        document.getElementById('successEventTitle').textContent = eventTitle;
        document.querySelector('#registrationModal h2').textContent = 'Регистрация: ' + eventTitle;
        
        // Показать модальное окно
        document.getElementById('registrationModal').style.display = 'block';
        document.getElementById('registrationForm').style.display = 'block';
        document.getElementById('registrationSuccess').style.display = 'none';
    });
});

// Закрытие модального окна
document.querySelector('#registrationModal .close').addEventListener('click', function() {
    document.getElementById('registrationModal').style.display = 'none';
});

// Закрытие модального окна при клике вне его
window.addEventListener('click', function(event) {
    const modal = document.getElementById('registrationModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});

function closeRegistrationModal() {
    document.getElementById('registrationModal').style.display = 'none';
    location.reload(); // Обновить страницу для обновления статуса регистрации
}

// Обработка формы регистрации
document.getElementById('registerEventForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('register_event.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Показать сообщение об успехе
            document.getElementById('registrationForm').style.display = 'none';
            document.getElementById('registrationSuccess').style.display = 'block';
        } else {
            alert('Ошибка: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при регистрации');
    });
});

// Инициализация телефона для зарегистрированных пользователей
<?php if (isLoggedIn()): ?>
document.addEventListener('DOMContentLoaded', function() {
    // Заполнить данные пользователя
    const userPhone = '<?php echo $_SESSION['user_phone'] ?? ''; ?>';
    if (userPhone) {
        document.getElementById('userPhone').value = userPhone;
    }
});
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
<?php
include 'includes/config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: events.php');
    exit;
}

$event_id = intval($_GET['id']);

// Получение информации о мероприятии
$stmt = $pdo->prepare("
    SELECT e.*, et.name as type_name, 
           (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id) as participants_count
    FROM events e 
    LEFT JOIN event_types et ON e.type_id = et.id 
    WHERE e.id = ?
");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    echo '<div class="container"><div class="error-message">Мероприятие не найдено</div></div>';
    include 'includes/footer.php';
    exit;
}

// Получение услуг мероприятия
$services_stmt = $pdo->prepare("
    SELECT s.*, es.quantity 
    FROM event_services es 
    JOIN services s ON es.service_id = s.id 
    WHERE es.event_id = ?
");
$services_stmt->execute([$event_id]);
$services = $services_stmt->fetchAll();

// Проверка регистрации пользователя
$is_registered = false;
if (isLoggedIn()) {
    $check_stmt = $pdo->prepare("SELECT id FROM event_participants WHERE event_id = ? AND user_id = ?");
    $check_stmt->execute([$event_id, $_SESSION['user_id']]);
    $is_registered = $check_stmt->fetch();
}
?>

<section class="event-details-page">
    <div class="container">
        <div class="event-detail-card">
            <div class="event-detail-header">
                <div>
                    <h1 class="event-detail-title"><?php echo htmlspecialchars($event['title']); ?></h1>
                    <span class="event-detail-type"><?php echo $event['type_name']; ?></span>
                </div>
                
                <div class="event-detail-actions">
                    <?php if (isLoggedIn()): ?>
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
                        <a href="login.php?redirect=event_details.php?id=<?php echo $event['id']; ?>" class="btn-primary">
                            🔑 Войдите для регистрации
                        </a>
                    <?php endif; ?>
                    <a href="events.php" class="btn-secondary">← Назад к мероприятиям</a>
                </div>
            </div>
            
            <div class="event-detail-info">
                <div class="event-info-item">
                    <strong>📅 Дата и время:</strong>
                    <span><?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?></span>
                </div>
                
                <div class="event-info-item">
                    <strong>📍 Место проведения:</strong>
                    <span><?php echo htmlspecialchars($event['location']); ?></span>
                </div>
                
                <div class="event-info-item">
                    <strong>👥 Участники:</strong>
                    <span><?php echo $event['participants_count']; ?> / <?php echo $event['max_participants']; ?></span>
                </div>
                
                <?php if ($event['budget']): ?>
                <div class="event-info-item">
                    <strong>💰 Бюджет:</strong>
                    <span><?php echo number_format($event['budget'], 0, ',', ' '); ?> руб.</span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="event-detail-description">
                <h3>О мероприятии</h3>
                <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
            </div>
            
            <?php if (count($services) > 0): ?>
            <div class="event-services">
                <h3>Включенные услуги</h3>
                <div class="services-list">
                    <?php foreach ($services as $service): ?>
                        <div class="service-item">
                            <span class="service-name"><?php echo htmlspecialchars($service['name']); ?></span>
                            <span class="service-price"><?php echo number_format($service['price'], 0, ',', ' '); ?> руб.</span>
                            <?php if ($service['quantity'] > 1): ?>
                                <span class="service-quantity">×<?php echo $service['quantity']; ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Модальное окно регистрации (такое же как в events.php) -->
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
// Скрипт для модального окна регистрации (аналогичный events.php)
document.querySelectorAll('.register-btn').forEach(button => {
    button.addEventListener('click', function() {
        const eventId = this.getAttribute('data-event-id');
        const eventTitle = this.getAttribute('data-event-title');
        
        document.getElementById('eventId').value = eventId;
        document.getElementById('successEventTitle').textContent = eventTitle;
        document.querySelector('#registrationModal h2').textContent = 'Регистрация: ' + eventTitle;
        
        document.getElementById('registrationModal').style.display = 'block';
        document.getElementById('registrationForm').style.display = 'block';
        document.getElementById('registrationSuccess').style.display = 'none';
    });
});

document.querySelector('#registrationModal .close').addEventListener('click', function() {
    document.getElementById('registrationModal').style.display = 'none';
});

window.addEventListener('click', function(event) {
    const modal = document.getElementById('registrationModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});

function closeRegistrationModal() {
    document.getElementById('registrationModal').style.display = 'none';
    location.reload();
}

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

<?php if (isLoggedIn()): ?>
document.addEventListener('DOMContentLoaded', function() {
    const userPhone = '<?php echo $_SESSION['user_phone'] ?? ''; ?>';
    if (userPhone) {
        document.getElementById('userPhone').value = userPhone;
    }
});
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
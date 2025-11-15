<?php
include 'includes/config.php';
include 'includes/header.php';

// Получение услуг
$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
?>

<section class="services-page">
    <div class="container">
        <h1>Наши услуги</h1>
        <p class="page-description">
            Мы предлагаем полный спектр услуг по организации мероприятий любого масштаба и сложности. 
            От концепции до реализации - мы берем на себя все заботы.
        </p>

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <?php
                        // Иконки для разных типов услуг
                        $icons = [
                            'Кейтеринг' => '🍽️',
                            'Декор' => '🎨',
                            'Звук' => '🔊',
                            'Свет' => '💡',
                            'Ведущий' => '🎤',
                            'Фото' => '📷',
                            'Видео' => '🎥',
                            'Транспорт' => '🚗',
                            'Размещение' => '🏨'
                        ];
                        
                        $icon = $icons[$service['name']] ?? '🎯';
                        echo $icon;
                        ?>
                    </div>
                    
                    <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                    
                    <div class="service-description">
                        <?php echo nl2br(htmlspecialchars($service['description'])); ?>
                    </div>
                    
                    <div class="service-price">
                        <strong>От <?php echo number_format($service['price'], 0, ',', ' '); ?> руб.</strong>
                    </div>
                    
                    <div class="service-actions">
                        <button class="btn-primary request-service" 
                                data-service="<?php echo htmlspecialchars($service['name']); ?>">
                            Заказать услугу
                        </button>
                        <a href="contact.php" class="btn-secondary">Консультация</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Дополнительные пакеты услуг -->
        <div class="service-packages">
            <h2>Готовые пакеты услуг</h2>
            <div class="packages-grid">
                <div class="package-card">
                    <h3>Базовый пакет</h3>
                    <ul>
                        <li>Разработка концепции мероприятия</li>
                        <li>Подбор и бронирование площадки</li>
                        <li>Базовое звуковое оборудование</li>
                        <li>Фотограф (2 часа)</li>
                    </ul>
                    <div class="package-price">от 50 000 руб.</div>
                </div>
                
                <div class="package-card featured">
                    <h3>Стандартный пакет</h3>
                    <ul>
                        <li>Все услуги базового пакета</li>
                        <li>Профессиональный ведущий</li>
                        <li>Полный свет и звук</li>
                        <li>Фото и видео съемка</li>
                        <li>Кейтеринг (фуршет)</li>
                    </ul>
                    <div class="package-price">от 100 000 руб.</div>
                </div>
                
                <div class="package-card">
                    <h3>Премиум пакет</h3>
                    <ul>
                        <li>Все услуги стандартного пакета</li>
                        <li>VIP декор и оформление</li>
                        <li>Артисты и шоу-программа</li>
                        <li>Трансфер для гостей</li>
                        <li>Персональный координатор</li>
                    </ul>
                    <div class="package-price">от 200 000 руб.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Модальное окно заказа услуги -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Заказ услуги</h2>
        <form id="serviceOrderForm">
            <input type="hidden" id="selectedService" name="service">
            
            <div class="form-group">
                <label for="clientName">Ваше имя:</label>
                <input type="text" id="clientName" name="name" required 
                       value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="clientEmail">Email:</label>
                <input type="email" id="clientEmail" name="email" required
                       value="<?php echo isLoggedIn() ? '' : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="clientPhone">Телефон:</label>
                <input type="tel" id="clientPhone" name="phone" required 
                       pattern="\+7\d{10}">
            </div>
            
            <div class="form-group">
                <label for="eventDate">Дата мероприятия:</label>
                <input type="date" id="eventDate" name="event_date" required>
            </div>
            
            <div class="form-group">
                <label for="message">Дополнительная информация:</label>
                <textarea id="message" name="message" rows="4" 
                          placeholder="Опишите ваше мероприятие, количество гостей, особые пожелания..."></textarea>
            </div>
            
            <button type="submit" class="btn-primary">Отправить заявку</button>
        </form>
    </div>
</div>

<script>
// Обработка модального окна заказа услуг
document.querySelectorAll('.request-service').forEach(button => {
    button.addEventListener('click', function() {
        const serviceName = this.getAttribute('data-service');
        document.getElementById('selectedService').value = serviceName;
        document.querySelector('#serviceModal h2').textContent = 'Заказ услуги: ' + serviceName;
        document.getElementById('serviceModal').style.display = 'block';
    });
});

// Закрытие модального окна
document.querySelector('.close').addEventListener('click', function() {
    document.getElementById('serviceModal').style.display = 'none';
});

// Обработка формы заказа
document.getElementById('serviceOrderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Заявка отправлена! Мы свяжемся с вами в ближайшее время.');
    document.getElementById('serviceModal').style.display = 'none';
    this.reset();
});
</script>

<?php include 'includes/footer.php'; ?>
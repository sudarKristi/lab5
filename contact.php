<?php
include 'includes/config.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    $errors = [];
    
    // Валидация
    if (empty($name)) {
        $errors[] = "Поле имя обязательно для заполнения";
    }
    
    if (empty($email)) {
        $errors[] = "Поле email обязательно для заполнения";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email";
    }
    
    if (empty($subject)) {
        $errors[] = "Поле тема обязательно для заполнения";
    }
    
    if (empty($message)) {
        $errors[] = "Поле сообщение обязательно для заполнения";
    } elseif (strlen($message) < 10) {
        $errors[] = "Сообщение должно содержать минимум 10 символов";
    }
    
    if (empty($errors)) {
        // Сохранение в базу данных
        $stmt = $pdo->prepare("INSERT INTO contact_requests (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$name, $email, $phone, $subject, $message])) {
            $success = "Сообщение отправлено! Мы свяжемся с вами в ближайшее время.";
            
            // Очистка полей формы
            $name = $email = $phone = $subject = $message = '';
        } else {
            $errors[] = "Ошибка при отправке сообщения. Попробуйте еще раз.";
        }
    }
}
?>

<section class="contact-page">
    <div class="container">
        <h1>Свяжитесь с нами</h1>
        
        <div class="contact-content">
            <div class="contact-info">
                <h2>Контактная информация</h2>
                
                <div class="contact-item">
                    <h3>📞 Телефон</h3>
                    <p>+7 (999) 123-45-67</p>
                    <p>+7 (495) 123-45-67</p>
                </div>
                
                <div class="contact-item">
                    <h3>✉️ Email</h3>
                    <p>info@eventpro.ru</p>
                    <p>booking@eventpro.ru</p>
                </div>
                
                <div class="contact-item">
                    <h3>🏢 Адрес</h3>
                    <p>г. Москва, ул. Тверская, д. 10</p>
                    <p>Бизнес-центр "Central Plaza", офис 505</p>
                </div>
                
                <div class="contact-item">
                    <h3>🕒 Режим работы</h3>
                    <p>Пн-Пт: 9:00 - 20:00</p>
                    <p>Сб-Вс: 10:00 - 18:00</p>
                </div>
                
                <div class="social-links">
                    <h3>Мы в соцсетях</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon">📘</a>
                        <a href="#" class="social-icon">📷</a>
                        <a href="#" class="social-icon">🐦</a>
                        <a href="#" class="social-icon">📺</a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h2>Форма обратной связи</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <?php foreach ($errors as $error): ?>
                            <p class="error"><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($success)): ?>
                    <div class="success-message">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="contactForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Ваше имя *</label>
                            <input type="text" id="name" name="name" required
                                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                                   pattern="[A-Za-zА-Яа-яЁё\s]{2,50}">
                            <span class="error-hint" id="nameError"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                            <span class="error-hint" id="emailError"></span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Телефон</label>
                            <input type="tel" id="phone" name="phone"
                                   value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                                   pattern="\+7\d{10}">
                            <span class="error-hint" id="phoneError"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Тема сообщения *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Выберите тему</option>
                                <option value="Организация мероприятия" <?php echo (isset($subject) && $subject == 'Организация мероприятия') ? 'selected' : ''; ?>>Организация мероприятия</option>
                                <option value="Консультация" <?php echo (isset($subject) && $subject == 'Консультация') ? 'selected' : ''; ?>>Консультация</option>
                                <option value="Заказ услуги" <?php echo (isset($subject) && $subject == 'Заказ услуги') ? 'selected' : ''; ?>>Заказ услуги</option>
                                <option value="Сотрудничество" <?php echo (isset($subject) && $subject == 'Сотрудничество') ? 'selected' : ''; ?>>Сотрудничество</option>
                                <option value="Другое" <?php echo (isset($subject) && $subject == 'Другое') ? 'selected' : ''; ?>>Другое</option>
                            </select>
                            <span class="error-hint" id="subjectError"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Сообщение *</label>
                        <textarea id="message" name="message" rows="6" required
                                  placeholder="Опишите ваши пожелания или задайте вопрос..."><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                        <span class="error-hint" id="messageError"></span>
                    </div>
                    
                    <button type="submit" class="btn-primary">Отправить сообщение</button>
                </form>
            </div>
        </div>
        
        <!-- Карта -->
        <div class="map-section">
            <h2>Как нас найти</h2>
            <div class="map-placeholder">
                <div class="map-content">
                    <h3>г. Москва, ул. Тверская, д. 10</h3>
                    <p>Бизнес-центр "Central Plaza", офис 505</p>
                    <p>🚇 Ближайшие станции метро: Тверская, Пушкинская, Чеховская</p>
                    <div class="map-directions">
                        <button class="btn-secondary" onclick="showDirections()">Показать маршрут</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Валидация формы обратной связи
document.getElementById('contactForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Проверка имени
    const name = document.getElementById('name');
    const nameError = document.getElementById('nameError');
    if (!name.value.trim()) {
        showError(nameError, 'Поле обязательно для заполнения');
        isValid = false;
    } else {
        clearError(nameError);
    }
    
    // Проверка email
    const email = document.getElementById('email');
    const emailError = document.getElementById('emailError');
    if (!email.value.trim()) {
        showError(emailError, 'Поле обязательно для заполнения');
        isValid = false;
    } else if (!isValidEmail(email.value)) {
        showError(emailError, 'Введите корректный email');
        isValid = false;
    } else {
        clearError(emailError);
    }
    
    // Проверка темы
    const subject = document.getElementById('subject');
    const subjectError = document.getElementById('subjectError');
    if (!subject.value) {
        showError(subjectError, 'Выберите тему сообщения');
        isValid = false;
    } else {
        clearError(subjectError);
    }
    
    // Проверка сообщения
    const message = document.getElementById('message');
    const messageError = document.getElementById('messageError');
    if (!message.value.trim()) {
        showError(messageError, 'Поле обязательно для заполнения');
        isValid = false;
    } else if (message.value.trim().length < 10) {
        showError(messageError, 'Сообщение должно содержать минимум 10 символов');
        isValid = false;
    } else {
        clearError(messageError);
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});

function showDirections() {
    alert('Проложить маршрут можно через Яндекс.Карты или Google Maps по адресу: г. Москва, ул. Тверская, д. 10');
}
</script>

<?php include 'includes/footer.php'; ?>
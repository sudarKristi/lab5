<?php
include 'includes/config.php';
include 'includes/header.php';

// Получаем статистику для главной
$upcoming_events = $pdo->query("SELECT COUNT(*) FROM events WHERE event_date > NOW()")->fetchColumn();
$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_participants = $pdo->query("SELECT COUNT(*) FROM event_participants")->fetchColumn();
?>

<section class="hero">
    <div class="hero-content">
        <h1>EventPro - Профессиональная организация мероприятий</h1>
        <p>Создаем незабываемые события любого масштаба с 2010 года</p>
        <a href="events.php" class="cta-button">Посмотреть мероприятия</a>
        <a href="contact.php" class="cta-button" style="background-color: var(--secondary-color); margin-left: 1rem;">Связаться с нами</a>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Почему выбирают EventPro?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <h3>🎯 10+ лет опыта</h3>
                <p>Более 10 лет успешной работы в сфере организации мероприятий. Провели более 500 успешных событий.</p>
            </div>
            <div class="feature-card">
                <h3>👥 Профессиональная команда</h3>
                <p>Наша команда состоит из опытных организаторов, дизайнеров и технических специалистов.</p>
            </div>
            <div class="feature-card">
                <h3>💰 Прозрачные цены</h3>
                <p>Никаких скрытых платежей. Все расходы согласовываются заранее и фиксируются в договоре.</p>
            </div>
            <div class="feature-card">
                <h3>⏱️ Соблюдение сроков</h3>
                <p>Гарантируем выполнение всех работ в оговоренные сроки. Ценим ваше время.</p>
            </div>
            <div class="feature-card">
                <h3>🎨 Индивидуальный подход</h3>
                <p>Каждое мероприятие разрабатывается с учетом ваших пожеланий и корпоративного стиля.</p>
            </div>
            <div class="feature-card">
                <h3>📞 Полное сопровождение</h3>
                <p>От идеи до реализации. Персональный менеджер сопровождает вас на всех этапах.</p>
            </div>
        </div>
    </div>
</section>

<section class="upcoming-events">
    <div class="container">
        <h2>Ближайшие мероприятия</h2>
        <p style="text-align: center; margin-bottom: 2rem; color: #666;">Присоединяйтесь к нашим предстоящим событиям</p>
        
        <div class="events-grid">
            <?php
            try {
                $stmt = $pdo->query("
                    SELECT e.*, et.name as type_name, 
                           (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id) as participants_count
                    FROM events e 
                    LEFT JOIN event_types et ON e.type_id = et.id 
                    WHERE e.event_date > NOW() 
                    ORDER BY e.event_date ASC 
                    LIMIT 6
                ");
                $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($events) > 0) {
                    foreach ($events as $event) {
                        echo '<div class="event-card">';
                        echo '<h3>' . htmlspecialchars($event['title']) . '</h3>';
                        echo '<p><strong>Тип:</strong> ' . htmlspecialchars($event['type_name']) . '</p>';
                        echo '<p><strong>Дата:</strong> ' . date('d.m.Y H:i', strtotime($event['event_date'])) . '</p>';
                        echo '<p><strong>Место:</strong> ' . htmlspecialchars($event['location']) . '</p>';
                        echo '<p><strong>Участники:</strong> ' . $event['participants_count'] . '/' . $event['max_participants'] . '</p>';
                        if ($event['budget']) {
                            echo '<p><strong>Бюджет:</strong> ' . number_format($event['budget'], 0, ',', ' ') . ' руб.</p>';
                        }
                        echo '<a href="event_details.php?id=' . $event['id'] . '" class="cta-button" style="display: block; text-align: center; margin-top: 1rem;">Подробнее</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">';
                    echo '<p>На данный момент нет предстоящих мероприятий</p>';
                    echo '</div>';
                }
            } catch (PDOException $e) {
                echo '<div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">';
                echo '<p>Ошибка загрузки мероприятий</p>';
                echo '</div>';
            }
            ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="events.php" class="cta-button">Все мероприятия</a>
        </div>
    </div>
</section>

<section class="services-preview" style="background-color: #f8f9fa; padding: 4rem 0;">
    <div class="container">
        <h2>Наши услуги</h2>
        <p style="text-align: center; margin-bottom: 2rem; color: #666;">Полный спектр услуг для организации вашего мероприятия</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <h3>🎪 Организация мероприятий</h3>
                <p>Полный цикл организации: от концепции до реализации. Конференции, семинары, корпоративы.</p>
            </div>
            <div class="feature-card">
                <h3>🍽️ Кейтеринг</h3>
                <p>Профессиональное банкетное обслуживание. Разработка меню, обслуживание, бармены.</p>
            </div>
            <div class="feature-card">
                <h3>🎨 Декор и оформление</h3>
                <p>Разработка дизайна и оформление пространства. Цветы, свет, тематический декор.</p>
            </div>
            <div class="feature-card">
                <h3>🎤 Техническое оснащение</h3>
                <p>Звуковое и световое оборудование, сцена, проекторы. Профессиональный монтаж.</p>
            </div>
            <div class="feature-card">
                <h3>📷 Фото и видео съемка</h3>
                <p>Профессиональная съемка мероприятия. Репортажная и постановочная съемка.</p>
            </div>
            <div class="feature-card">
                <h3>🚗 Транспорт и логистика</h3>
                <p>Организация трансфера, размещение гостей, логистика мероприятия.</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="services.php" class="cta-button">Все услуги</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
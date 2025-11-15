<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<section class="about-page">
    <div class="container">
        <h1>О компании EventPro</h1>
        
        <div class="about-hero">
            <div class="about-content">
                <h2>Мы создаем незабываемые события</h2>
                <p>
                    EventPro - это команда профессионалов с более чем 10-летним опытом в организации мероприятий 
                    любого масштаба и сложности. Мы превращаем ваши идеи в реальность, создавая уникальные 
                    и запоминающиеся события.
                </p>
                
                <div class="stats">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Успешных мероприятий</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Постоянных клиентов</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">10</span>
                        <span class="stat-label">Лет опыта</span>
                    </div>
                </div>
            </div>
            
            <div class="about-image">
                <img src="images/123456.jpeg" alt="Наша команда">
            </div>
        </div>

        <!-- Наши ценности -->
        <section class="values-section">
            <h2>Наши ценности</h2>
            <div class="values-grid">
                <div class="value-card">
                    <h3>Профессионализм</h3>
                    <p>Наша команда состоит из опытных специалистов, которые знают все тонкости организации мероприятий</p>
                </div>
                
                <div class="value-card">
                    <h3>Креативность</h3>
                    <p>Мы создаем уникальные концепции, которые отражают индивидуальность каждого клиента</p>
                </div>
                
                <div class="value-card">
                    <h3>Надежность</h3>
                    <p>Мы гарантируем выполнение всех обязательств в установленные сроки</p>
                </div>
                
                <div class="value-card">
                    <h3>Внимание к деталям</h3>
                    <p>Мы учитываем каждую мелочь, чтобы ваше мероприятие было идеальным</p>
                </div>
            </div>
        </section>

        <!-- Команда -->
        <section class="team-section">
            <h2>Наша команда</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="images/nnn.jpg" alt="Анна Петрова">
                    </div>
                    <h3>Анна Петрова</h3>
                    <p class="member-role">Генеральный директор</p>
                    <p>Опыт работы в event-индустрии - 12 лет</p>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">
                        <img src="images/pasan2.jpg" alt="Иван Сидоров">
                    </div>
                    <h3>Иван Сидоров</h3>
                    <p class="member-role">Креативный директор</p>
                    <p>Специалист по разработке уникальных концепций</p>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">
                        <img src="images/shipm.jpg" alt="Мария Козлова">
                    </div>
                    <h3>Мария Козлова</h3>
                    <p class="member-role">Менеджер проектов</p>
                    <p>Координация мероприятий от А до Я</p>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">
                        <img src="images/pasan1.jpg" alt="Дмитрий Волков">
                    </div>
                    <h3>Дмитрий Волков</h3>
                    <p class="member-role">Технический директор</p>
                    <p>Обеспечение технической поддержки мероприятий</p>
                </div>
            </div>
        </section>

        <!-- Отзывы -->
        <section class="testimonials-section">
            <h2>Отзывы клиентов</h2>
            <div class="testimonials-slider">
                <?php
                $testimonials = $pdo->query("
                    SELECT r.*, u.name as user_name 
                    FROM reviews r 
                    JOIN users u ON r.user_id = u.id 
                    ORDER BY r.created_at DESC 
                    LIMIT 3
                ")->fetchAll();
                
                foreach ($testimonials as $testimonial):
                ?>
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "<?php echo htmlspecialchars($testimonial['comment']); ?>"
                        </div>
                        <div class="testimonial-author">
                            <strong><?php echo htmlspecialchars($testimonial['user_name']); ?></strong>
                            <div class="rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= $testimonial['rating'] ? 'filled' : ''; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
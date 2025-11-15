<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Получение статистики
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'events' => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
    'upcoming_events' => $pdo->query("SELECT COUNT(*) FROM events WHERE event_date > NOW()")->fetchColumn(),
    'participants' => $pdo->query("SELECT COUNT(*) FROM event_participants")->fetchColumn(),
    'services' => $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'revenue' => $pdo->query("SELECT COALESCE(SUM(budget), 0) FROM events")->fetchColumn()
];

// Функция для безопасного получения данных представления
function getViewData($pdo, $viewName, $limit = 5) {
    try {
        return $pdo->query("SELECT * FROM $viewName LIMIT $limit")->fetchAll();
    } catch (Exception $e) {
        error_log("Error loading view $viewName: " . $e->getMessage());
        return [];
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дашборд - EventPro Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
   
    
    <div class="admin-container">
        <?php include 'admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <header class="admin-header">
                <h1>Панель администратора</h1>
            </header>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <h3>Всего пользователей</h3>
                    <p class="stat-number"><?php echo $stats['users']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Всего мероприятий</h3>
                    <p class="stat-number"><?php echo $stats['events']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Предстоящие мероприятия</h3>
                    <p class="stat-number"><?php echo $stats['upcoming_events']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Всего участников</h3>
                    <p class="stat-number"><?php echo $stats['participants']; ?></p>
                </div>
            </div>
            
            <section class="admin-section">
                <h2>Представления (SQL запросы)</h2>
                <div class="queries-grid">
                    
                    <!-- 1. Конференции -->
                    <div class="query-card">
                        <h3>1. Конференции</h3>
                        <?php $query1 = getViewData($pdo, 'view_conferences'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Дата</th>
                                    <th>Место</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query1 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($row['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 2. Мероприятия в Конференц-зале А -->
                    <div class="query-card">
                        <h3>2. Мероприятия в Конференц-зале А</h3>
                        <?php $query2 = getViewData($pdo, 'view_events_conference_hall_a'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Дата</th>
                                    <th>Тип</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query2 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($row['event_date'])); ?></td>
                                    <td><?php echo $row['type_name'] ?? '-'; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 3. Мероприятия по дате -->
                    <div class="query-card">
                        <h3>3. Мероприятия по возрастанию даты</h3>
                        <?php $query3 = getViewData($pdo, 'view_events_sorted_by_date'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Дата</th>
                                    <th>Участники</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query3 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($row['event_date'])); ?></td>
                                    <td><?php echo $row['participants_count']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 4. Мероприятия с участниками > 2 -->
                    <div class="query-card">
                        <h3>4. Популярные мероприятия (>2 участников)</h3>
                        <?php $query4 = getViewData($pdo, 'view_popular_events'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Участники</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query4 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo $row['participants_count']; ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($row['event_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 5. Мероприятия на неделе -->
                    <div class="query-card">
                        <h3>5. Мероприятия на этой неделе</h3>
                        <?php $query5 = getViewData($pdo, 'view_events_next_week'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Дата</th>
                                    <th>Место</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query5 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($row['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 6. Участники мероприятий -->
                    <div class="query-card">
                        <h3>6. Участники мероприятий</h3>
                        <?php $query6 = getViewData($pdo, 'view_event_participants'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Мероприятие</th>
                                    <th>Участник</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query6 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['event_title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 7. Мероприятия выше среднего -->
                    <div class="query-card">
                        <h3>7. Мероприятия выше среднего по участникам</h3>
                        <?php $query7 = getViewData($pdo, 'view_events_above_average'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Участники</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query7 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo $row['participants_count']; ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($row['event_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 8. Мероприятия с малым количеством мест -->
                    <div class="query-card">
                        <h3>8. Мероприятия с малым количеством мест</h3>
                        <?php $query8 = getViewData($pdo, 'view_events_few_spots'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Свободно мест</th>
                                    <th>Всего мест</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query8 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo $row['available_spots']; ?></td>
                                    <td><?php echo $row['max_participants']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 9. Высокобюджетные мероприятия -->
                    <div class="query-card">
                        <h3>9. Высокобюджетные мероприятия</h3>
                        <?php $query9 = getViewData($pdo, 'view_high_budget_events'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Бюджет</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query9 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo number_format($row['budget'], 0, ',', ' '); ?> руб.</td>
                                    <td><?php echo date('d.m.Y', strtotime($row['event_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 10. Мероприятия начинающиеся скоро -->
                    <div class="query-card">
                        <h3>10. Мероприятия начинающиеся скоро</h3>
                        <?php $query10 = getViewData($pdo, 'view_events_starting_soon'); ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Дата</th>
                                    <th>Дней до начала</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($query10 as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($row['event_date'])); ?></td>
                                    <td><?php echo $row['days_until_start']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </section>
        </main>
    </div>

   
</body>
</html>
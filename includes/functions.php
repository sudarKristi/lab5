<?php
// Вспомогательные функции

function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^\+7\d{10}$/', $phone);
}

function formatDate($date, $format = 'd.m.Y H:i') {
    return date($format, strtotime($date));
}

function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' руб.';
}

function getEventStatus($event_date) {
    $now = time();
    $event_time = strtotime($event_date);
    
    if ($event_time > $now) {
        return 'upcoming';
    } else {
        return 'completed';
    }
}

function getDaysUntilEvent($event_date) {
    $now = time();
    $event_time = strtotime($event_date);
    $diff = $event_time - $now;
    
    return floor($diff / (60 * 60 * 24));
}

// Функции для работы с представлениями (SQL запросы)

function getEventsByType($pdo, $type_name) {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name as type_name 
        FROM events e 
        JOIN event_types et ON e.type_id = et.id 
        WHERE et.name = ?
    ");
    $stmt->execute([$type_name]);
    return $stmt->fetchAll();
}

function getEventsByLocation($pdo, $location) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE location LIKE ?");
    $stmt->execute(["%$location%"]);
    return $stmt->fetchAll();
}

function getEventsSortedByDate($pdo) {
    return $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
}

function getEventsWithMinParticipants($pdo, $min_participants) {
    $stmt = $pdo->prepare("
        SELECT e.*, 
               (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id) as participants_count
        FROM events e 
        HAVING participants_count > ?
    ");
    $stmt->execute([$min_participants]);
    return $stmt->fetchAll();
}

function getEventsInDateRange($pdo, $start_date, $end_date) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE event_date BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    return $stmt->fetchAll();
}

function getEventParticipants($pdo, $event_id) {
    $stmt = $pdo->prepare("
        SELECT u.name, u.email, ep.registration_date 
        FROM event_participants ep 
        JOIN users u ON ep.user_id = u.id 
        WHERE ep.event_id = ?
    ");
    $stmt->execute([$event_id]);
    return $stmt->fetchAll();
}

function getEventsAboveAverageParticipants($pdo) {
    return $pdo->query("
        SELECT e.*, 
               (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id) as participants_count
        FROM events e 
        HAVING participants_count > (
            SELECT AVG(participant_count) FROM (
                SELECT COUNT(*) as participant_count 
                FROM event_participants 
                GROUP BY event_id
            ) as counts
        )
    ")->fetchAll();
}

function getEventsWithFewSpots($pdo, $max_spots) {
    $stmt = $pdo->prepare("
        SELECT e.*, 
               (e.max_participants - (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id)) as available_spots
        FROM events e 
        HAVING available_spots < ? AND available_spots > 0
    ");
    $stmt->execute([$max_spots]);
    return $stmt->fetchAll();
}

function getEventsWithBudgetAbove($pdo, $min_budget) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE budget > ?");
    $stmt->execute([$min_budget]);
    return $stmt->fetchAll();
}

function getEventsStartingSoon($pdo, $days = 7) {
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime("+$days days"));
    
    $stmt = $pdo->prepare("SELECT * FROM events WHERE event_date BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    return $stmt->fetchAll();
}
?>
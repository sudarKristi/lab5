<?php
include 'includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация']);
    exit;
}

$event_id = intval($_POST['event_id']);
$user_id = $_SESSION['user_id'];
$phone = trim($_POST['phone']);
$special_requests = trim($_POST['special_requests'] ?? '');

// Проверка существования мероприятия
$event_stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND event_date > NOW()");
$event_stmt->execute([$event_id]);
$event = $event_stmt->fetch();

if (!$event) {
    echo json_encode(['success' => false, 'message' => 'Мероприятие не найдено или уже прошло']);
    exit;
}

// Проверка доступности мест
$participants_stmt = $pdo->prepare("SELECT COUNT(*) FROM event_participants WHERE event_id = ?");
$participants_stmt->execute([$event_id]);
$participants_count = $participants_stmt->fetchColumn();

if ($participants_count >= $event['max_participants']) {
    echo json_encode(['success' => false, 'message' => 'На мероприятие нет свободных мест']);
    exit;
}

// Проверка, не зарегистрирован ли уже пользователь
$check_stmt = $pdo->prepare("SELECT id FROM event_participants WHERE event_id = ? AND user_id = ?");
$check_stmt->execute([$event_id, $user_id]);

if ($check_stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Вы уже зарегистрированы на это мероприятие']);
    exit;
}

// Обновление телефона пользователя, если он изменился
if (!empty($phone)) {
    $update_stmt = $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?");
    $update_stmt->execute([$phone, $user_id]);
    $_SESSION['user_phone'] = $phone;
}

// Регистрация на мероприятие
try {
    $register_stmt = $pdo->prepare("INSERT INTO event_participants (event_id, user_id) VALUES (?, ?)");
    $register_stmt->execute([$event_id, $user_id]);
    
    echo json_encode(['success' => true, 'message' => 'Регистрация успешна']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка при регистрации: ' . $e->getMessage()]);
}
?>
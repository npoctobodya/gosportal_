<?php
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);

if (!preg_match('~\d{4} \d{6}~u', $data['number'])) {
    die('Неверные серия и номер водительских прав');
}

if (!preg_match('~^([A-D]|[A-D][1]|[B-D][E]|[MT]|[T][bm]|[CD][1][E])(?:, (?!\z)([A-D]|[A-D][1]|[B-D][E]|[MT]|[T][bm]|[CD][1][E]))*$~u', $data['categories'])) {
    die('Категории заполнены неверно');
} else {
    $data['categories'] = implode(', ', array_unique(explode(', ',$data['categories'])));
}
$user = currentUser();

$pdo = getPDO();
$query = "SELECT fk_user FROM Licenses
        WHERE fk_user = :user";

$stmt = $pdo->prepare($query);
try {
    $stmt->execute(['user' => $user['user_id']]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Что-то пошло не так: ' . $e->getMessage());
}

if ($res == '') {
    $query = "INSERT INTO Licenses (fk_user, number, place, date, expiry, categories)
            VALUES (:user, :number, :place, :date, :expiry, :categories)";

    $stmt = $pdo->prepare($query);
    $params = [
        'user' => $user['user_id'],
        'number' => $data['number'],
        'place' => $data['place'],
        'date' => $data['date'],
        'expiry' => $data['expiry'],
        'categories' => $data['categories'],
    ];

    try {
        $stmt->execute($params);
    } catch (PDOException $e) {
        die('Что-то пошло не так: ' . $e->getMessage());
    }
    die('Водительские права добавлены');
}

$query = "UPDATE Licenses
SET number = :number, place = :place, date = :date, expiry = :expiry, categories = :categories
WHERE fk_user = :user";

$stmt = $pdo->prepare($query);
$params = [
    'user' => $user['user_id'],
    'number' => $data['number'],
    'place' => $data['place'],
    'date' => $data['date'],
    'expiry' => $data['expiry'],
    'categories' => $data['categories'],
];
try {
    $stmt->execute($params);
} catch (PDOException $e) {
    die('Что-то пошло не так: ' . $e->getMessage());
}
die('Данные водительских прав изменены');
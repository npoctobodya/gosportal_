<?php
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);

if (!preg_match('~\d{4} \d{6}~u', $data['number'])) {
    die('Неверная серия паспорта');
}

$user = currentUser();

$pdo = getPDO();
$query = "SELECT fk_user FROM Passports
        WHERE fk_user = :user";

$stmt = $pdo->prepare($query);
try {
    $stmt->execute(['user' => $user['user_id']]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Что-то пошло не так: ' . $e->getMessage());
}

if ($res == '') {
    $query = "INSERT INTO Passports (fk_user, number, place, date, birthdate, birthplace)
            VALUES (:user, :number, :place, :date, :birthdate, :birthplace)";

    $stmt = $pdo->prepare($query);
    $params = [
        'user' => $user['user_id'],
        'number' => $data['number'],
        'place' => $data['place'],
        'date' => $data['date'],
        'birthdate' => $data['birthDate'],
        'birthplace' => $data['birthPlace'],
    ];

    try {
        $stmt->execute($params);
    } catch (PDOException $e) {
        die('Что-то пошло не так: ' . $e->getMessage());
    }
    die('Паспорт добавлен');
}

$query = "UPDATE Passports 
SET number = :number, place = :place, date = :date, birthdate = :birthdate, birthplace = :birthplace
WHERE fk_user = :user";

$stmt = $pdo->prepare($query);
$params = [
    'user' => $user['user_id'],
    'number' => $data['number'],
    'place' => $data['place'],
    'date' => $data['date'],
    'birthdate' => $data['birthDate'],
    'birthplace' => $data['birthPlace'],
];
try {
    $stmt->execute($params);
} catch (PDOException $e) {
    die('Что-то пошло не так: ' . $e->getMessage());
}
die('Данные паспорта изменены');
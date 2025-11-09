<?php
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);

$user = currentUser();

if (!password_verify($data['currPass'], $user['password'])) {
    echo 'Текущий пароль неверный';
    die();
}

if ($data['newPass'] != $data['repPass']) {
    echo 'Пароли не совпадают';
    die();
}

if ($data['newPass'] == $data['currPass']) {
    echo 'Новый пароль не должен совпадать с текущим';
    die();
}

sendPasswordChanged($user['email'], 'Изменение пароля');
$pdo = getPDO();
$query = "UPDATE Users
            SET password = :newPassword
            WHERE user_id = :user";

$stmt = $pdo->prepare($query);
$params = [
    'user' => $user['user_id'],
    'newPassword' => password_hash($data['newPass'], PASSWORD_DEFAULT),
];
$stmt->execute($params);
echo 'Пароль изменён';
die();
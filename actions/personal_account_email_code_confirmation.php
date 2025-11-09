<?php
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['email'])) {
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        echo 'Неверный email';
        die();
    }
    $pdo = getPDO();
    $query = "SELECT email FROM Users
            WHERE email = :email";

    $stmt = $pdo->prepare($query);

    $stmt->execute(["email"=> $data["email"]]);

    if ($stmt->rowCount() > 0) {
        die("Такой email уже существует");
    }
    $code = random_int(100000, 999999);
    $_SESSION['code'] = $code;
    $_SESSION['newEmail'] = $data['email'];
    sendConfirmationCode($data['email'], $code, "Подтверждение электронной почты", "");
    echo 'Письмо успешно отправлено';
    die();
}
if ($data['code'] != $_SESSION['code']) {
    echo 'Неверный код';
    die();
}

$pdo = getPDO();

$query = "UPDATE Users
            SET email = :newEmail
            WHERE user_id = :user";

$stmt = $pdo->prepare($query);
$params = [
    'user' => $_SESSION['user']['id'],
    'newEmail' => $_SESSION['newEmail'],
];
$stmt->execute($params);
echo $_SESSION['newEmail'];
unset(
    $_SESSION['newEmail'],
    $_SESSION['code']
);
die();
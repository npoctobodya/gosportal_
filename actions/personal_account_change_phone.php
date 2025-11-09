<?php
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data['phone']) && !preg_match('~^(?:\+7|8)\d{10}$~', $data['phone'])) {
    echo 'Неверный номер телефона';
    die();
} else if (empty($data['phone'])) {
    $user = currentUser();
    $pdo = getPDO();

    $query = "UPDATE Users
            SET phone = NULL
            WHERE user_id = :user";

    $stmt = $pdo->prepare($query);
    $params = [
        'user' => $user['user_id'],
    ];
    $stmt->execute($params);
    sendPhoneChanged($user['email'], 'Изменение номера телефона');
    echo 'Номер телефона изменён';
    die();
} else {
    $data['phone'] = str_replace('+7', '8', $data['phone']);
    $user = currentUser();
    $pdo = getPDO();
    $query = "SELECT phone FROM Users
            WHERE phone = :phone";

    $stmt = $pdo->prepare($query);

    $stmt->execute(["phone"=> $data["phone"]]);

    if ($stmt->rowCount() > 0) {
        die("Такой номер уже существует");
    }
    
    $query = "UPDATE Users
    SET phone = :phone
    WHERE user_id = :user";

    $stmt = $pdo->prepare($query);
    $params = [
        "phone" => $data["phone"],
        "user" => $user["user_id"],
    ];
    $stmt->execute($params);
    sendPhoneChanged($user['email'], 'Изменение номера телефона');
    die("Телефон изменён");
}


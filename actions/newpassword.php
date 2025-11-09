<?php
require_once __DIR__ . "/../helpers.php";

if ($_POST['newPassword'] != $_POST['repeatNewPassword']) {
    $_SESSION['validation']['repeatNewPassword'] = 'Пароли не совпадают';
    redirect('/../newpassword.php');
}

$email = $_SESSION['resetEmail'] ?? null;
$user = findUser($email);

if (password_verify($_POST['newPassword'], $user['password'])) {
    $_SESSION['validation']['repeatNewPassword'] = 'Новый пароль должен отличаться от предыдущего';
    redirect('/../newpassword.php');
}

$pdo = getPDO();
$query = "UPDATE Users
            SET password = :newPassword
            WHERE user_id = :user";

$stmt = $pdo->prepare($query);
$params = [
    'user' => $user['user_id'],
    'newPassword' => password_hash($_POST['newPassword'], PASSWORD_DEFAULT),
];
$stmt->execute($params);
$_SESSION['old']['email'] = $email;
sendPasswordChanged($user['email'], 'Изменение пароля');
unset($_SESSION['resetEmail'], $_SESSION['validation']);
redirect("/../index.php");
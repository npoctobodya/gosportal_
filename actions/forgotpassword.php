<?php
require_once __DIR__ . "/../helpers.php";

$email = $_POST['resetEmail'] ?? null;

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['validation']['resetEmail'] = 'Неверный email';
    $_SESSION['old']['resetEmail'] = $email;
    redirect("/../forgotpassword.php");
}

$user = findUser($email);

if (!$user) {
    $_SESSION['validation']['resetEmail'] = "Пользователь не найден!";
    $_SESSION['old']['resetEmail'] = $email;
    redirect("/../forgotpassword.php");
}
$_SESSION['resetEmail'] = $email;
$_SESSION['resetCode'] = random_int(100000, 999999);
sendResetCode($email, $_SESSION['resetCode'], 'Сброс пароля');
redirect("/../forgotpassword_code_confirmation.php");
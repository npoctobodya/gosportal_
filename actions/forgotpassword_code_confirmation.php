<?php
require_once __DIR__ . "/../helpers.php";

$code = $_POST['code'] ?? null;

if ($code != $_SESSION['resetCode']) {
    $_SESSION['validation']['code'] = 'Неверный код';
    redirect("/../forgotpassword_code_confirmation.php");
}
unset($_SESSION['resetCode'], $_SESSION['validation']);
redirect("/../newpassword.php");
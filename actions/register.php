<?php
require_once(__DIR__ . "/../helpers.php");

$name = $_POST['name'];
$lastname = $_POST['lastname'];
$surname = $_POST['surname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$repeatPassword = $_POST['repeatPassword'];

$code = random_int(100000, 999999);

$_SESSION['code'] = $code;
$_SESSION['name'] = $name;
$_SESSION['lastname'] = $lastname;
$_SESSION['surname'] = $surname;
$_SESSION['email'] = $email;
$_SESSION['phone'] = $phone;
$_SESSION['password'] = $password;

if (!isset($_SESSION['validation']['code'])) {
    $_SESSION['validation'] = [];
    cyrilicAndSpacesValidation($name, 'name', 'Имя должно');
    cyrilicAndSpacesValidation($lastname, 'lastname', 'Фамилия должна');

    if (!empty($surname)) {
        cyrilicAndSpacesValidation($surname, 'surname', 'Отчество должно');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['validation']['email'] = 'Неверный email';
    }

    if (!empty($phone) && !preg_match('~^(?:\+7|8)\d{10}$~', $phone)) {
        $_SESSION['validation']['phone'] = 'Неверный номер телефона';
    } else {
        $phone = str_replace('+7', '8', $phone);
    }

    if ($password !== $repeatPassword) {
        $_SESSION['validation']['repeatPassword'] = 'Пароли не совпадают';
    } else {
        unset($repeatPassword);
    }

    if (!empty($_SESSION['validation'])) {
        setOldValuesToSessionAndRedirect(true, $name, $lastname, $surname, $email, $phone);
    }

    $pdo = getPDO();

    $query = "SELECT email AS _email, phone AS _phone FROM `Users`
            WHERE Users.email = :email OR Users.phone = :phone";

    $params = [
        'email' => $email,
        'phone' => $phone,
    ];

    $stmt = $pdo->prepare($query);

    try {
        $stmt->execute($params);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die($e->getMessage());
    }

    if ($data['_email'] ?? null == $email) {
        $_SESSION['validation']['email'] = 'Пользователь с таким email уже существует';
    }

    if ($phone != '' && $data["_phone"] ?? null == $phone) {
        $_SESSION['validation']['phone'] = 'Пользователь с таким телефоном уже существует';
    }

    if (!empty($_SESSION['validation'])) {
        setOldValuesToSessionAndRedirect(true, $name, $lastname, $surname, $email, $phone);
    }

    unset($pdo);
    
    sendConfirmationCode($email, $code, "Подтверждение электронной почты", "");

}
redirect('register_code_confirmation.php');
?>

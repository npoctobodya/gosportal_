<?php
require_once __DIR__ . '/../helpers.php';

if ($_POST['code'] == $_SESSION['code']) {
    $pdo = getPDO();
    $query = "INSERT INTO Users (name, lastname, surname, email, phone, password) 
            VALUES (:name, :lastname, :surname, :email, :phone, :password)";

    $params = [
        'name' => $_SESSION['name'],
        'lastname' => $_SESSION['lastname'],
        'surname' => $_SESSION['surname'],
        'email' => $_SESSION['email'],
        'phone' => $_SESSION['phone'],
        'password' => password_hash($_SESSION['password'], PASSWORD_DEFAULT),
    ];

    $stmt = $pdo->prepare($query);

    try {
        $stmt->execute($params);
    } catch (Exception $e) {
        die($e->getMessage());
    }
    $_SESSION['old']['email'] = $_SESSION['email'];
    unset(
        $_SESSION['name'],
        $_SESSION['lastname'],
        $_SESSION['surname'],
        $_SESSION['email'],
        $_SESSION['phone'],
        $_SESSION['password'],
        $_SESSION['code'],
        $_SESSION['validation']['code']
    );
    redirect("/../index.php");
} else {
    $_SESSION['validation']['code'] = 'Неверный код';
    redirect('register_code_confirmation.php');
}
?>
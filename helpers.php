<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
function redirect(string $path)
{
    header("Location: $path");
    die();
}
function isInvalid(string $fieldName): void
{
    if (isset($_SESSION['validation'][$fieldName])) {
        echo '<small>' . $_SESSION['validation'][$fieldName] . "<br></small>";
        unset($_SESSION['validation'][$fieldName]);
    }
}
function setOldValue(string $fieldName): void
{
    if (isset($_SESSION['old'][$fieldName])) {
        echo 'value="' . $_SESSION['old'][$fieldName] . '"';
        unset($_SESSION['old'][$fieldName]);
    }
}
function cyrilicAndSpacesValidation(string $str, string $key, string $outMessage): void
{
    if (!preg_match("~^[А-ЯЁ][а-яё]*$~u", $str)) {
        $_SESSION['validation'][$key] = $outMessage . ' содержать только символы кириллицы';
    }
}
function setOldValuesToSessionAndRedirect($redirect, $name, $lastname, $surname, $email, $phone): void
{
    $_SESSION['old']['name'] = $name;
    $_SESSION['old']['lastname'] = $lastname;
    $_SESSION['old']['surname'] = $surname;
    $_SESSION['old']['email'] = $email;
    $_SESSION['old']['phone'] = $phone;
    if ($redirect) {
        redirect("/register.php");
    }
}
function getPDO(): PDO
{
    try {
        return new PDO("mysql:host=MySQL-8.0;dbname=GosPortal", 'root', null);
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}
function findUser(string $email): array|bool
{
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM Users
                                WHERE email = :email");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function currentUser(): array|false
{
    $pdo = getPDO();

    if (!isset($_SESSION['user'])) {
        return false;
    }

    $userId = $_SESSION['user']['id'] ?? null;

    $stmt = $pdo->prepare("SELECT * FROM Users
                                WHERE user_id = :userId");
    $stmt->execute(['userId' => $userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function logout(): void
{
    unset($_SESSION['user']['id']);
    redirect("/../index.php");
}
function checkAuth(): void
{
    if (!isset($_SESSION['user']['id'])) {
        redirect('/index.php');
    }
}
function checkGuest(): void
{
    if (isset($_SESSION['user']['id'])) {
        redirect('/main.php');
    }
}
function newPHPMailer(): PHPMailer
{
    require_once 'vendor/autoload.php';
    require_once 'mail/config.php';

    // настройки SMTP
    $mail = new PHPMailer();
    $mail->CharSet = 'UTF-8';
    $mail->Mailer = 'smtp';
    $mail->Host = 'ssl://smtp.yandex.ru';
    $mail->Port = 465;
    $mail->SMTPAuth = true;
    $mail->Username = $yourEmail; // ваш email - тот же что и в поле From:
    $mail->Password = $password; // ваш пароль;

    // формируем письмо
    // от кого: это поле должно быть равно вашему email иначе будет ошибка
    $mail->setFrom($yourEmail, 'gosportal');
    return $mail;
}

function sendConfirmationCode($email, $code, $subject = '', $name = ''): void
{
    $mail = newPHPMailer();
    // кому - получатель письма
    $mail->addAddress($email, $name);  // кому

    $mail->Subject = $subject; // тема письма

    $mail->msgHTML("<html><body>
        <h1>Ваш код подтверждения: " . $code . "</h1>
        </html></body>");

    if (!$mail->send()) { // отправляем письмо
        echo 'Ошибка: ' . $mail->ErrorInfo;
    }
}

function sendPasswordChanged($email, $subject = '', $name = ''): void
{
    $mail = newPHPMailer();
    // кому - получатель письма
    $mail->addAddress($email, $name);  // кому

    $mail->Subject = $subject; // тема письма

    $mail->msgHTML("<html><body>
        <h1>Пароль был изменён</h1>
        </html></body>");

    if (!$mail->send()) { // отправляем письмо
        echo 'Ошибка: ' . $mail->ErrorInfo;
    }
}
function sendPhoneChanged($email, $subject = '', $name = ''): void
{
    $mail = newPHPMailer();
    // кому - получатель письма
    $mail->addAddress($email, $name);  // кому

    $mail->Subject = $subject; // тема письма

    $mail->msgHTML("<html><body>
        <h1>Номер телефона был изменён</h1>
        </html></body>");

    if (!$mail->send()) { // отправляем письмо
        echo 'Ошибка: ' . $mail->ErrorInfo;
    }
}
function sendResetCode($email, $code, $subject = '', $name = ''): void
{
    $mail = newPHPMailer();
    // кому - получатель письма
    $mail->addAddress($email, $name);  // кому

    $mail->Subject = $subject; // тема письма

    $mail->msgHTML("<html><body>
        <h1>Код для сброса пароля: " . $code . "</h1>
        </html></body>");

    if (!$mail->send()) { // отправляем письмо
        echo 'Ошибка: ' . $mail->ErrorInfo;
    }
}
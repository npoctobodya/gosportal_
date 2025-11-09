<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once 'config.php';

use PHPMailer\PHPMailer\PHPMailer;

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
$mail->setFrom($yourEmail, 'Ваше Имя');

// кому - получатель письма
$mail->addAddress('ivanov.bogdan.ru@gmail.com', 'Имя Получателя');  // кому

$mail->Subject = 'Проверка';  // тема письма

echo random_int(100000, 999999);
$mail->msgHTML("<html><body>
				<h1>Проверка связи!</h1>
				<p>Это тестовое письмо.</p>
				</html></body>");


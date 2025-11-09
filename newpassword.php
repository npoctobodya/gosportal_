<?php
require_once(__DIR__ . "/helpers.php");
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сброс пароля</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6e6e7;
            background: #e6e6e7;
            background-image: radial-gradient(circle, #fafafa, #d3d3d3, #aeaeae, #8a8a8a, #686868);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            -webkit-box-shadow: 0px 0px 100px 0px rgba(0, 0, 0, 0.59);
            -moz-box-shadow: 0px 0px 100px 0px rgba(0, 0, 0, 0.59);
            box-shadow: 0px 0px 100px 0px rgba(0, 0, 0, 0.59);
        }

        h2 {
            text-align: center;
            color: black;
        }

        input {
            width: 97%;
            padding: 10px 0px 10px 10px;
            margin: 15px 0px 1px 0px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: rgb(244, 244, 244);
        }

        #vhod {
            font-size: 0.95em;
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background-color: rgb(51, 51, 51);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        #vhod:hover {
            background-color: rgb(71, 71, 71);
        }

        .footer {
            text-align: center;
            margin-top: 10px;
        }

        small {
            color: red;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Новый пароль</h2>
        <form action="actions/newpassword.php" method="POST">
            <input type="password" name="newPassword" placeholder="Новый пароль"
                title="Введите новый пароль" required>
            <input type="password" name="repeatNewPassword" placeholder="Повторите новый пароль"
                title="Повторите новый пароль" required>
            <div style="height: 20px;"><?php isInvalid('repeatNewPassword'); ?></div>
            <button id="vhod" type="submit">Продолжить</button>
        </form>
    </div>
</body>
</html>
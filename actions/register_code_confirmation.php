<?php
require_once __DIR__ . '/../helpers.php';
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подтверждение регистрации</title>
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

        .container {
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

        #continue {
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

        #continue:hover {
            background-color: rgb(71, 71, 71);
        }

        #forgpass,
        #regbutton {
            font-size: 0.95em;
            text-decoration: none;
            color: #007bff;
            border: none;
            background-color: white;
            padding-left: 0px;
            padding-right: 0px;
            cursor: pointer;

        }

        #forgpass:hover,
        #regbutton:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        small {
            color: red;
        }
    </style>
</head>

<body>
    <div class="container">
        <h4>Код подтверждения отправлен на адрес <?php echo $_SESSION['email'] ?></h4>
        <form action="register_query.php" method="POST">
            <input type="text" name="code" placeholder="Код подтверждения" title="Введите код подтверждения" required>
            <?php isInvalid('code');
                unset($_SESSION['validation']['code']);?>
            <button id="continue" type="submit">Продолжить</button>
        </form>
    </div>
</body>
</html>
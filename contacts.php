<?php
require_once(__DIR__ . "/helpers.php");

checkAuth();

$user = currentUser();
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ГосПортал</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container a {
            color: #343a40;
            text-decoration: none;
        }

        .container a:hover {
            color: #343a40;
            text-decoration: underline;
        }

        .container a:visited {
            color: #343a40;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="buttons_acc">
            <form class="buttons_acc" action="main.php" method="GET">
                <button style="margin: 0px 2px 0px 2px;" type="submit">Главная</button>
            </form>
            <form class="buttons_acc" action="personalaccount.php" method="GET">
                <button style="margin: 0px 2px 0px 2px;" type="submit">Личный кабинет</button>
            </form>
            <form class="buttons_acc" action="contacts.php" method="GET">
                <div
                    style="position: absolute; width: 57px; height: 2px; margin-left: 9px; margin-top: 40px; background-color: white;">
                </div>
                <button style="margin: 0px 2px 0px 2px; transform: none; pointer-events: none;">Контакты</button>
            </form>
            <form class="buttons_acc" action="/actions/logout.php" method="POST">
                <button style="background: none;" type="submit">
                    <img height="30px" src="images/logout.png">
                </button>
            </form>
        </div>
        <div class="search-container">
            <input id="search" type="text" placeholder="Поиск...">
            <ul class="search-list">
                <li><a href="health.php">Услуги: Здоровье</a></li>
                <li><a href="documents.php">Услуги: Документы</a></li>
                <li><a href="other.php">Услуги: Прочее</a></li>
                <li><a href="ndfl_map.php">Услуги: Справка о доходах 2-НДФЛ</a></li>
                <li><a href="passport_map.php">Услуги: Получение / замена паспорта</a></li>
                <li><a href="pensya_map.php">Услуги: Справка о размере пенсии и иных выплат СФР</a></li>
                <li><a href="predpensioner_map.php">Услуги: Справка о статусе предпенсионера</a></li>
                <li><a href="sudimost_map.php">Услуги: Справка об отсутствии судимости</a></li>
                <li><a href="trudbook_map.php">Услуги: Выписка из электронной трудовой книжки</a></li>
                <li><a href="mydocuments.php">Мои документы</a></li>
                <li><a href="contacts.php">Контакты</a></li>
                <li><a href="notifications.php">Мои заявления</a></li>
                <li><a href="personalaccount.php">Личный кабинет</a></li>
            </ul>
        </div>
    </div>
    <div class="buttons">
        <form action="mydocuments.php" method="GET">
            <button type="submit" style="background-color: #00000000"><img width="50" height="50"
                    src="images/mydocuments copy.png">
                <br>мои документы</button>
        </form>
        <form action="health.php" method="GET"><button type="submit" style="background-color: #00000000"><img width="50"
                    height="50" src="images/health.png" alt="health" /><br>здоровье</button>
        </form>
        <form action="other.php" method="GET">
            <button style="background-color: #00000000"><img width="50" height="50" src="images/categorize.png"
                    alt="categorize" /><br>прочее</button>
        </form>
        <form action="documents.php" method="GET">
            <button style="background-color: #00000000" type="submit"><img width="50" height="50"
                    src="images/document.png" alt="law" /><br>документы</button>
        </form>
        <form action="notifications.php" method="GET">
            <button style="background-color: #00000000" type="submit"><img width="50" height="50"
                    src="images/notification.png"><br>мои заявления</button>
        </form>
    </div>
    <div class="container">
        <h2>Связаться с нами</h2>
        <img src="images/gmaillogo.png" style="width: 25px; height: 25px; padding-left: 2px"><br>
        <a href="mailto:ivanov.bogdan.ru@gmail.com">ivanov.bogdan.ru@gmail.com</a><br><br>
        <img src="images/vklogo.png" style="width: 30px; height: 30px; padding: 0px"><br>
        <a href="https://vk.com/glonce">vk.com/glonce</a><br>
        <a href="https://vk.com/iamfromhell666">vk.com/iamfromhell666</a><br>
        <a href="https://vk.com/natasha_devkina">vk.com/natasha_devkina</a><br><br>
        <img src="images/tglogo.png" style="width: 30px; height: 30px; padding: 0px"><br>
        <a href="https://t.me/UnknownPersonG">t.me/UnknownPersonG</a><br>
        <a href="https://t.me/Glonce">t.me/Glonce</a><br>
    </div>
    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <script src="js/search.js"></script>
</body>
</html>
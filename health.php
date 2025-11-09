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
        .custom-balloon {
            font-family: Arial, sans-serif;
            padding: 10px;
        }

        .balloon-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .balloon-address {
            color: #666;
        }
    </style>
    <script src="https://api-maps.yandex.ru/2.1/?apikey=22ff53e4-1c8d-4b7e-8b8a-86b5746bd577&lang=ru_RU"></script>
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
                <button style="margin: 0px 2px 0px 2px;" type="submit">Контакты</button>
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
        <form action="health.php" method="GET">
            <div
                style="position: absolute; width: 58px; height: 2px; margin-top: 60px; background-color:rgb(255, 255, 255);">
            </div><button type="submit" style="background-color: #00000000"><img width="50" height="50"
                    src="images/health.png" alt="health" /><br>здоровье</button>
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
    <div>
        <div class="container" style="display: flex; flex-direction: column; align-items: center;">
            <h2>Выберите больницу</h2>
            <div style="max-width: 750px; max-height: 80vh; width: 90%; min-height: 500px;" id="map"></div>
            <button id="searchAgain" class="blackButton">Повторить поиск</button>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <script type="text/javascript">
        var myMap;
        var searchControl;

        function init() {
            myMap = new ymaps.Map('map', {
                center: [55.74, 37.58],
                zoom: 13,
                controls: ['zoomControl', 'geolocationControl']
            });

            // Создаем экземпляр элемента управления «поиск по карте»
            searchControl = new ymaps.control.SearchControl({
                options: {
                    provider: 'yandex#search',
                    noPlacemark: false, // Оставляем метки на карте
                    noPopup: true,      // Скрываем попап с результатами
                    noSelect: true,     // Запрещаем выделение результатов
                    resultsPerPage: 50  // Увеличиваем количество результатов
                }
            });

            // Добавляем контрол на карту, но скрываем его
            myMap.controls.add(searchControl);
            searchControl.options.set('visible', false);

            // Подписываемся на событие успешного завершения поиска
            searchControl.events.add('load', function (event) {
                var results = searchControl.getResultsArray();
                results.forEach(function (placemark) {
                    // Получаем данные о месте
                    var properties = placemark.properties;
                    var name = properties.get('name');
                    var address = properties.get('description');

                    // Создаем кастомный контент для балуна
                    var balloonContent = [
                        '<div class="custom-balloon">',
                        '<form action="zapis_doctor.php" method="POST">',
                        '<div class="balloon-title">' + name + '</div>',
                        '<div class="balloon-address">' + address + '</div>',
                        '<input style="display: none;" type="text" name="hospital" value="' + name + '">',
                        '<input style="display: none;" type="text" name="address" value="' + address + '">',
                        '<button class="blackButton" type="submit">Перейти к записи к врачу</button>',
                        '</form>',
                        '</div>'
                    ].join('');

                    // Устанавливаем кастомный балун
                    placemark.options.set('balloonContentLayout', ymaps.templateLayoutFactory.createClass(balloonContent));
                });
            });

            // Выполняем первоначальный поиск больниц
            searchHospitals();

            // Назначаем обработчик для кнопки
            document.getElementById('searchAgain').addEventListener('click', searchHospitals);
        }

        function searchHospitals() {
            // Очищаем предыдущие результаты поиска
            searchControl.clear();

            // Выполняем новый поиск
            searchControl.search('больница');
        }

        ymaps.ready(init);
    </script>
    <script src="js/search.js"></script>
</body>
</html>
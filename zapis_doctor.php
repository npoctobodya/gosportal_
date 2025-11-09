<?php
require_once(__DIR__ . "/helpers.php");

checkAuth();

$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <title>Запись к врачу</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />
    <link rel="stylesheet" href="style.css">
    <style>
        .container-zapis {
            display: flex;
            place-content: center;
            flex-direction: row;
            margin: 20px 17vw;
            justify-content: space-between;
        }

        .container-zapis-header {
            background-color: #fff;
            place-items: center;
            margin: 20px 17vw;
            border-radius: 0.8rem;
            box-shadow: 0 0.8rem 1.6rem #23839d33;
        }

        .container-zapis-footer {
            background: none;
            display: flex;
            place-items: center;
            place-content: center;
            margin: 10px 17vw;
            border-radius: 0.8rem;
        }

        .container {
            border-radius: 0.8rem;
            box-shadow: 0 0.8rem 1.6rem #23839d33;
            display: flex;
            place-content: center;
            flex-direction: column;
            padding: 2rem;
            margin: 0;
            width: 384px;
        }

        .calendar {
            background-color: #FFF;
            border-radius: 0.8rem;
            box-shadow: 0 0.8rem 1.6rem rgba(35, 131, 157, 0.2);
            padding: 2rem;
        }

        .calendar__header {
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            padding: 0 0.4rem 1.2rem;
            text-transform: uppercase;
        }

        .calendar__day-names {
            border-bottom: 0.1rem solid #828889;
            display: flex;
            gap: 1.2rem;
            margin-bottom: 0.8rem;
            padding: 0.8rem 0;
        }

        .calendar__day-name {
            aspect-ratio: 1;
            color: #828889;
            font-weight: normal;
            text-align: center;
            width: 2.4rem;
        }

        .calendar__day_numbers {
            display: flex;
            flex-direction: column;
        }

        .calendar__day-numbers-row {
            display: flex;
            gap: 1.2rem;
            padding: 0.6rem 0;
        }

        .calendar__day-numbers-row:first-child {
            justify-content: flex-end;
        }

        .calendar__day-number {
            align-content: center;
            justify-content: center;
            align-items: center;
            aspect-ratio: 1;
            color: #000;
            border-radius: 5px;
            border-color: #23839D;
            background-color: #1ec553;
            display: flex;
            line-height: 1.4;
            text-align: center;
            width: 2.4rem;
        }


        .calendar__day-number:hover {
            background-color: #8febac;
            cursor: pointer;
        }

        .calendar__day-number--disabled {
            background-color: #d87676;
        }

        .calendar__day-number--disabled:hover {
            background-color: #636965;
            cursor: not-allowed;
        }

        .calendar__day-number--selected {
            box-shadow: 0 0 0 0.3rem rgb(0, 0, 0);
        }

        .calendar__day-number--selected:hover {
            background-color: #8febac;
            cursor: pointer;
        }

        #nextMonthButton {
            border: none;
            background: none;
            padding: 3px 0 0 5px;
            margin: 0;
        }

        #doctorSelect {
            border-radius: 8px;
            padding: 10px;
        }

        .timeSelect {
            display: grid;
            gap: 1rem;
            aspect-ratio: 1.1;
            color: #000;
            border-radius: 5px;
            line-height: 1.4;
            text-align: center;
        }

        .timeRow {
            display: flex;
            justify-content: center;
            gap: 1.2rem;
            padding: 0.2rem 0;
        }

        .timeValue {
            align-content: center;
            justify-content: center;
            align-items: center;
            aspect-ratio: 1.5;
            color: #000;
            border-radius: 5px;
            background-color: #1ec553;
            display: flex;
            line-height: 1;
            text-align: center;
            width: 3.2rem;

        }

        .timeValue:hover {
            background-color: #8febac;
            cursor: pointer;
        }

        .timeValue--disabled {
            align-content: center;
            justify-content: center;
            align-items: center;
            aspect-ratio: 1.5;
            color: #000;
            border-radius: 5px;
            display: flex;
            line-height: 1;
            text-align: center;
            width: 3.2rem;
            background-color: #d87676;
        }

        .timeValue--disabled:hover {
            background-color: #636965;
            cursor: not-allowed;
        }

        .timeValue--selected {
            align-content: center;
            justify-content: center;
            align-items: center;
            aspect-ratio: 1.5;
            color: #000;
            border-radius: 5px;
            background-color: #1ec553;
            display: flex;
            line-height: 1;
            text-align: center;
            width: 3.2rem;
            box-shadow: 0 0 0 0.3rem rgb(0, 0, 0);
        }

        .timeValue--selected:hover {
            background-color: #8febac;
            cursor: pointer;
        }

        .zapisButton {
            width: 100%;
            padding: 10px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background-color: rgb(51, 51, 51);
            font-size: 1.6rem;
            font-weight: bold;
            box-shadow: 0 0.8rem 1.6rem #23839d33;
        }

        .zapisButton:hover {
            background-color: rgb(71, 71, 71);
        }

        .zapisButton--disabled {
            width: 100%;
            padding: 10px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background-color: rgba(51, 51, 51, 0.5);
            font-size: 1.6rem;
            font-weight: bold;
            box-shadow: 0 0.8rem 1.6rem #23839d33;
        }

        .zapisButton--disabled:hover {
            cursor: not-allowed;
        }

        @media (max-width: 1300px) {

            .container-zapis-header {
                display: flex;
                place-items: center;
                place-content: center;
                margin: 10px 5%;
                background-color: white;
                border-radius: 0.8rem;
                box-shadow: 0 0.8rem 1.6rem #23839d33;
                min-width: 297px;
            }

            .container-zapis {
                display: flex;
                flex-direction: column;
                margin: 20px;
                place-items: center;
            }

            .container-zapis-footer {
                background: none;
                display: flex;
                place-items: center;
                place-content: center;
                margin: 10px 17vw;
                border-radius: 0.8rem;
                min-width: 227px;
            }

            .container {
                border-radius: 0.8rem;
                box-shadow: 0 0.8rem 1.6rem #23839d33;
                display: flex;
                place-content: center;
                flex-direction: column;
                padding: 2.2rem;
                margin: 0;
                width: 227px;
            }

            .calendar {
                background-color: #FFF;
                border-radius: 0.8rem;
                box-shadow: 0 0.8rem 1.6rem rgba(35, 131, 157, 0.2);
                padding: 2.2rem;
                width: min-content;
                margin-bottom: 40px;
            }

            .calendar__header {
                font-weight: bold;
                display: flex;
                justify-content: space-between;
                padding: 0 0.4rem 1.2rem;
                text-transform: uppercase;
            }

            .calendar__day-names {
                border-bottom: 0.1rem solid #828889;
                display: flex;
                gap: 0.92rem;
                margin-bottom: 0.8rem;
                padding: 0.8rem 0;
            }

            .calendar__day-name {
                aspect-ratio: 1;
                color: #828889;
                font-weight: normal;
                text-align: center;
                width: 1.2rem;
            }

            .calendar__day_numbers {
                display: flex;
                flex-direction: column;
            }

            .calendar__day-numbers-row {
                display: flex;
                gap: 0.5rem;
                padding: 0.4rem 0;
            }

            .calendar__day-numbers-row:first-child {
                justify-content: flex-end;
            }

            .calendar__day-number {
                align-content: center;
                justify-content: center;
                align-items: center;
                aspect-ratio: 1;
                color: #000;
                border-radius: 5px;
                border-color: #23839D;
                background-color: #1ec553;
                display: flex;
                line-height: 1.2;
                text-align: center;
                width: 1.6rem;
            }

            .calendar__day-number--disabled {
                background-color: #d87676;
            }

            .calendar__day-number--selected {
                background-color: #1ec553;
                box-shadow: 0 0 0 0.2rem rgb(0, 0, 0);
            }

            .timeSelect {
                display: grid;
                gap: 0.4rem;
                aspect-ratio: 1.1;
                color: #000;
                border-radius: 5px;
                line-height: 1.1;
                text-align: center;
            }

            .timeRow {
                display: flex;
                justify-content: center;
                gap: 0.5rem;
                padding: 0.2rem 0;
            }

            .timeValue {
                align-content: center;
                justify-content: center;
                align-items: center;
                aspect-ratio: 1.5;
                color: #000;
                border-radius: 5px;
                background-color: #1ec553;
                display: flex;
                line-height: 1;
                text-align: center;
                width: 2.5rem;
            }

            .timeValue--disabled {
                align-content: center;
                justify-content: center;
                align-items: center;
                aspect-ratio: 1.5;
                color: #000;
                border-radius: 5px;
                display: flex;
                line-height: 1;
                text-align: center;
                width: 2.5rem;
                background-color: #d87676;
            }

            .timeValue--selected {
                align-content: center;
                justify-content: center;
                align-items: center;
                aspect-ratio: 1.5;
                color: #000;
                border-radius: 5px;
                background-color: #1ec553;
                display: flex;
                line-height: 1;
                text-align: center;
                width: 2.5rem;
                box-shadow: 0 0 0 0.2rem rgb(0, 0, 0);
            }

            .timeValue--selected:hover {
                background-color: #8febac;
                cursor: pointer;
            }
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
    <div class="container-zapis-header">
        <h1>Запись к врачу</h1>
    </div>
    <div class="container-zapis">
        <div class="calendar">
            <center>
                <h2>Выбор даты</h2>
            </center>
            <header class="calendar__header">
                <div style="display: flex; flex-direction: row; align-items: center;">
                    <div class="calendar__month"></div>
                    <button id="nextMonthButton"><img id="imgButton" height="20px" width="20px"
                            src="images/calendar_arrow_down.png"></button>
                </div>
                <div class="calendar__year"></div>
            </header>
            <div class="calendar__grid">
                <div class="calendar__day-names">
                    <span class="calendar__day-name">Пн</span>
                    <span class="calendar__day-name">Вт</span>
                    <span class="calendar__day-name">Ср</span>
                    <span class="calendar__day-name">Чт</span>
                    <span class="calendar__day-name">Пт</span>
                    <span class="calendar__day-name">Сб</span>
                    <span class="calendar__day-name">Вс</span>
                </div>
                <div class="calendar__day-numbers"></div>
            </div>
            <h2>Выбранная дата:</h2>
            <div class="selectedDate">Дата не выбрана</div>
        </div>
        <div class="container">
            <label for="doctorSelect">
                <center>
                    <h2>Выбор врача</h2>
                </center>
            </label>
            <select id="doctorSelect" name="doctor">
                <option id="therapist" value="therapist">Терапевт</option>
                <option id="dentist" value="dentist">Дантист</option>
                <option id="cardiologist" value="cardiologist">Кардиолог</option>
            </select>
            <center>
                <h2>Выбор времени</h2>
            </center>
            <div class="timeSelect"></div>
        </div>
    </div>
    <form action="actions/zapis_doctor_submit.php" method="POST" class="container-zapis-footer">
        <input style="display: none" type="text" id="userSubmit" name="user">
        <input style="display: none" type="text" id="hospitalSubmit" name="hospital">
        <input style="display: none" type="text" id="addressSubmit" name="address">
        <input style="display: none" type="text" id="doctorSubmit" name="doctor">
        <input style="display: none" type="text" id="dateSubmit" name="date">
        <input style="display: none" type="text" id="timeSubmit" name="time">
        <button type="submit" id="submitButton" class="zapisButton--disabled">Записаться к врачу</button>
    </form>
    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <?php
    echo "<script>
        const address = " . '"' . $_POST["address"] . '"' . "
        const hospital = " . '"' . $_POST["hospital"] . '"' . "
        const user = " . '"' . $user["user_id"] . '"' . "
</script>";
    ?>
    <script src="js/zapis_doctor.js"></script>
</body>
</html>
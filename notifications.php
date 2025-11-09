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
    <link rel="stylesheet" href="style.css">
    <title>Мои заявления</title>
    <style>
        h1 {
            color: #333;
        }

        .container table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 20px;
        }

        .container th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .container th {
            background-color: #f2f2f2;
            color: #333;
            text-align: center;
        }

        .container tr:nth-child(even) {
            background-color: rgb(231, 231, 231);
        }

        @media (max-width: 700px) {

            table {
                font-size: 2.22vw;
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            .container th,
            td {
                border: 1px solid #ddd;
                padding: 6px;
                text-align: left;
            }

            .container th {
            background-color: #f2f2f2;
            color: #333;
            text-align: center;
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
            <div
                style="position: absolute; width: 92px; height: 2px; margin-top: 60px; background-color:rgb(255, 255, 255);">
            </div>
            <button style="background-color: #00000000" type="submit"><img width="50" height="50"
                    src="images/notification.png"><br>мои заявления</button>
        </form>
    </div>
    <div class="container">
        <center>
            <h2>Мои заявления</h2>
        </center>
        <table>
            <thead>
                <tr>
                    <th>Услуга</th>
                    <th>Статус</th>
                    <th>Название</th>
                    <th>Адрес</th>
                    <th>Дата</th>
                    <th>Время</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Подключение к базе данных
                try {
                    $pdo = getPDO();
                    $query = "SELECT * FROM Doctor_Zapises
                WHERE fk_user = :user
                ORDER BY date ASC, CAST(time AS time) ASC 
                LIMIT 20";

                    $stmt = $pdo->prepare($query);
                    $params = [
                        'user' => $user['user_id'],
                    ];
                    $stmt->execute($params);

                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['type']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['hospital']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['time']) . "</td>";
                        echo "</tr>";
                    }

                    $query = "SELECT * FROM Other_Zapises
                WHERE fk_user = :user
                ORDER BY date ASC, CAST(time AS time) ASC
                LIMIT 20";

                    $stmt = $pdo->prepare($query);
                    $params = [
                        'user' => $user['user_id'],
                    ];
                    $stmt->execute($params);
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['type']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['time']) . "</td>";
                        echo "</tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='6'>Ошибка при подключении к БД: " . $e->getMessage() . "</td></tr>";
                }
                unset($pdo);
                ?>
            </tbody>
        </table>
    </div>
    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <script src="js/search.js"></script>
</body>
</html>
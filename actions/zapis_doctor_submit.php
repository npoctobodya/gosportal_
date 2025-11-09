<?php
require_once(__DIR__ . "/../helpers.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$pdo = getPDO();

$query = "SELECT fk_user, hospital, address, doctor_name, date, time FROM Doctor_Zapises 
             WHERE fk_user = :user AND hospital = :hospital AND address = :address AND doctor_name = :doctor_name
             AND date = :date AND time = :time";

$stmt = $pdo->prepare($query);
$params = [
    'user' => $_POST['user'],
    'hospital' => $_POST['hospital'],
    'address' => $_POST['address'],
    'doctor_name' => $_POST['doctor'],
    'date' => $_POST['date'],
    'time' => $_POST['time'],
];
$stmt->execute($params);
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {

    $query = "INSERT INTO Doctor_Zapises (fk_user, hospital, address, doctor_name, date, time) 
            VALUES (:user, :hospital, :address, :doctor_name, :date, :time)";
    $stmt = $pdo->prepare($query);
    $params = [
        'user' => $_POST['user'],
        'hospital' => $_POST['hospital'],
        'address' => $_POST['address'],
        'doctor_name' => $_POST['doctor'],
        'date' => $_POST['date'],
        'time' => $_POST['time'],
    ];

    try {
        $stmt->execute($params);
    } catch (Exception $e) {
        die($e->getMessage());
    }
} else {
    redirect('/../main.php');
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Запись успешна</title>
    <link rel="stylesheet" href="/../style.css">
</head>

<body>
    <div class="navbar">
        <div class="buttons_acc">
            <form class="buttons_acc" action="/../main.php" method="GET">
                <button style="margin: 0px 2px 0px 2px;" type="submit">Главная</button>
            </form>
            <form class="buttons_acc" action="/../personalaccount.php" method="GET">
                <button style="margin: 0px 2px 0px 2px;" type="submit">Личный кабинет</button>
            </form>
            <form class="buttons_acc" action="/../contacts.php" method="GET">
                <button style="margin: 0px 2px 0px 2px;" type="submit">Контакты</button>
            </form>
            <form class="buttons_acc" action="logout.php" method="POST">
                <button style="background: none;" type="submit">
                    <img height="30px" src="/../images/logout.png">
                </button>
            </form>
        </div>
        <div class="search-container">
            <input id="search" type="text" placeholder="Поиск...">
            <ul class="search-list">
                <li><a href="/../health.php">Услуги: Здоровье</a></li>
                <li><a href="/../documents.php">Услуги: Документы</a></li>
                <li><a href="/../other.php">Услуги: Прочее</a></li>
                <li><a href="/../ndfl_map.php">Услуги: Справка о доходах 2-НДФЛ</a></li>
                <li><a href="/../passport_map.php">Услуги: Получение / замена паспорта</a></li>
                <li><a href="/../pensya_map.php">Услуги: Справка о размере пенсии и иных выплат СФР</a></li>
                <li><a href="/../predpensioner_map.php">Услуги: Справка о статусе предпенсионера</a></li>
                <li><a href="/../sudimost_map.php">Услуги: Справка об отсутствии судимости</a></li>
                <li><a href="/../trudbook_map.php">Услуги: Выписка из электронной трудовой книжки</a></li>
                <li><a href="/../mydocuments.php">Мои документы</a></li>
                <li><a href="/../contacts.php">Контакты</a></li>
                <li><a href="/../notifications.php">Мои заявления</a></li>
                <li><a href="/../personalaccount.php">Личный кабинет</a></li>
            </ul>
        </div>
    </div>
    <div class="buttons">
        <form action="/../mydocuments.php" method="GET">
            <button type="submit" style="background-color: #00000000"><img width="50" height="50"
                    src="/../images/mydocuments copy.png">
                <br>мои документы</button>
        </form>
        <form action="/../health.php" method="GET"><button type="submit" style="background-color: #00000000"><img width="50"
                    height="50" src="/../images/health.png" alt="health" /><br>здоровье</button>
        </form>
        <form action="/../other.php" method="GET">
            <button style="background-color: #00000000"><img width="50" height="50" src="/../images/categorize.png"
                    alt="categorize" /><br>прочее</button>
        </form>
        <form action="/../documents.php" method="GET">
            <button style="background-color: #00000000" type="submit"><img width="50" height="50"
                    src="/../images/document.png" alt="law" /><br>документы</button>
        </form>
        <form action="/../notifications.php" method="GET">
            <button style="background-color: #00000000" type="submit"><img width="50" height="50"
                    src="/../images/notification.png"><br>мои заявления</button>
        </form>
    </div>
    <div class="container" style="place-items: center; place-content: center;">
        <h1>Запись к врачу успешна</h1>
    </div>
    <div class="container" style="place-items: center; place-content: center;">
        <h2>Название</h2>
        <?php echo $_POST['hospital']; ?>
        <h2>Адрес</h2>
        <?php echo $_POST['address']; ?>
        <h2>Врач</h2>
        <?php echo $_POST['doctor']; ?>
        <h2>Дата</h2>
        <?php echo $_POST['date'] . " в " . $_POST['time']; ?>
        <form style="width: 100%;" method="GET" action="/../main.php">
            <center><button class="blackButton">Вернуться на главную</button></center>
        </form>
    </div>
    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <script src="/../js/search.js"></script>
</body>

</html>
<?php
require_once(__DIR__ . "/helpers.php");

checkAuth();

$user = currentUser();

$pdo = getPDO();
$query = "SELECT * FROM Passports
        WHERE fk_user = :user";

$stmt = $pdo->prepare($query);
$stmt->execute(['user' => $user['user_id']]);
$passport = $stmt->fetch(PDO::FETCH_ASSOC);

if ($passport == '') {
    $passport = [];
    $passport['number'] = 'Нет данных';
    $passport['place'] = 'Нет данных';
    $passport['birthplace'] = 'Нет данных';
    $passport['birthdate'] = 'Нет данных';
    $passport['date'] = 'Нет данных';
}

$query = "SELECT * FROM Licenses
        WHERE fk_user = :user";

$stmt = $pdo->prepare($query);
$stmt->execute(['user' => $user['user_id']]);
$license = $stmt->fetch(PDO::FETCH_ASSOC);

if ($license == '') {
    $license = [];
    $license['number'] = 'Нет данных';
    $license['place'] = 'Нет данных';
    $license['date'] = 'Нет данных';
    $license['expiry'] = 'Нет данных';
    $license['categories'] = 'Нет данных';
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои документы</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .passportForm--hidden,
        .licenseForm--hidden {
            display: none;
            animation: profileAni 300ms backwards;
        }

        .passportForm,
        .licenseForm {
            display: block;
            animation: profileAni 300ms ease-out;
        }

        .blackButton--small {
            font-size: 0.8em;
            width: 150px;
            padding: 3px 0px;
            margin-left: 10px;
            background-color: rgb(51, 51, 51);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .blackButton--small:hover {
            background-color: rgb(71, 71, 71);
        }

        @keyframes profileAni {
            0% {
                opacity: 0.2;
                transform: translateY(-1vh);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #passportForm input,
        #licenseForm input {
            color: black;
            width: 97%;
            padding: 10px 0px 10px 10px;
            margin: 10px 0px;
            border: none;
            border-radius: 8px;
            background-color: rgb(235, 232, 232);
        }

        .showButton {
            font-size: 1.3em;
            font-weight: bold;
            background-color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .showButton img {
            margin-right: 10px;
        }

        .showButton:hover {
            text-decoration: underline;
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
            <div
                style="position: absolute; width: 95px; height: 2px; margin-top: 60px; background-color:rgb(255, 255, 255);">
            </div>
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
        <center>
            <h2>Мои документы</h2>
        </center>
    </div>
    <div class="container">
        <button class="showButton" id="showPassport"><img id="showPassportArrow" src="images/arrow_right.png"
                height="15px" width="15px">Паспорт</button><br>
        <div id="passportForm" class="passportForm--hidden">
            <span>Серия и номер</span><br>
            <input id="passportNumber" placeholder="0123 456789" type="text" value="<?php echo $passport['number'] ?>"
                disabled><br>
            <span>Место выдачи</span><br>
            <input id="passportPlace" placeholder="Введите место выдачи" type="text"
                value="<?php echo $passport['place'] ?>" disabled><br>
            <span>Дата выдачи</span><br>
            <input id="passportDate" placeholder="ДД.ММ.ГГГГ" type="date" value="<?php echo $passport['date'] ?>"
                disabled><br>
            <span>Дата рождения</span><br>
            <input id="passportBirthDate" placeholder="ДД.ММ.ГГГГ" type="date"
                value="<?php echo $passport['birthdate'] ?>" disabled><br>
            <span>Место рождения</span><br>
            <input id="passportBirthPlace" placeholder="Введите место рождения" type="text"
                value="<?php echo $passport['birthplace'] ?>" disabled>
            <small id="invalidPassport" style="display: none; color: red"></small><br>
            <button id="changePassport" class="blackButton--small" style="margin-left: 0;">Изменить данные</button>
            <button id="cancelPassport" class="blackButton--small" style="display: none">Отмена</button>
        </div>
    </div>
    <div class="container">
        <button class="showButton" id="showLicense"><img id="showLicenseArrow" src="images/arrow_right.png"
                height="15px" width="15px">Водительские права</button><br>
        <div id="licenseForm" class="licenseForm--hidden">
            <span>Серия и номер</span><br>
            <input id="licenseNumber" type="text" placeholder="0123 456789" value="<?php echo $license['number'] ?>"
                disabled><br>
            <span>Место выдачи</span><br>
            <input id="licensePlace" type="text" placeholder="Введите место выдачи"
                value="<?php echo $license['place'] ?>" disabled><br>
            <span>Дата выдачи</span><br>
            <input id="licenseDate" placeholder="ДД.ММ.ГГГГ" type="date" value="<?php echo $license['date'] ?>"
                disabled><br>
            <span>Срок действия</span><br>
            <input id="licenseExpiry" placeholder="ДД.ММ.ГГГГ" type="date" value="<?php echo $license['expiry'] ?>"
                disabled><br>
            <span>Категории</span><br>
            <input id="licenseCategories" placeholder="A, B, C" type="text" value="<?php echo $license['categories'] ?>"
                disabled>
            <small id="invalidLicense" style="display: none; color: red"></small><br>
            <button id="changeLicense" class="blackButton--small" style="margin-left: 0;">Изменить данные</button>
            <button id="cancelLicense" class="blackButton--small" style="display: none">Отмена</button>
        </div>
    </div>
    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <script>
        async function sendRequestPassport(method, url, body, element) {
            const headers = {
                'Content-Type': 'application/json', // отправляем данные в виде json
            }
            element.style.display = 'contents'
            element.style.color = 'black'
            element.innerText = 'Жду ответ от сервера...\n'
            let response = await fetch(url, {
                method: method,
                body: JSON.stringify(body),
                headers: headers,
            })
            response = await response.text()
            if (response == 'Паспорт добавлен' || response == 'Данные паспорта изменены') {
                element.style.color = 'green'
                passportNumber.setAttribute('disabled', 'true')
                passportPlace.setAttribute('disabled', 'true')
                passportDate.setAttribute('disabled', 'true')
                passportBirthDate.setAttribute('disabled', 'true')
                passportBirthPlace.setAttribute('disabled', 'true')
                currentPassportNumber = passportNumber.value
                currentPassportPlace = passportPlace.value
                currentPassportDate = passportDate.value
                currentPassportBirthDate = passportBirthDate.value
                currentPassportBirthPlace = passportBirthPlace.value
                changePassport.innerText = 'Изменить данные'
                cancelPassport.style = 'display: none'
            } else {
                element.style.color = 'red'
            }
            element.innerText = "\n" + response
        }

        async function sendRequestLicense(method, url, body, element) {
            const headers = {
                'Content-Type': 'application/json', // отправляем данные в виде json
            }
            element.style.display = 'contents'
            element.style.color = 'black'
            element.innerText = 'Жду ответ от сервера...\n'
            let response = await fetch(url, {
                method: method,
                body: JSON.stringify(body),
                headers: headers,
            })
            response = await response.text()
            if (response == 'Водительские права добавлены' || response == 'Данные водительских прав изменены') {
                element.style.color = 'green'
                licenseNumber.setAttribute('disabled', 'true')
                licensePlace.setAttribute('disabled', 'true')
                licenseDate.setAttribute('disabled', 'true')
                licenseExpiry.setAttribute('disabled', 'true')
                licenseCategories.setAttribute('disabled', 'true')
                currentLicenseNumber = licenseNumber.value
                currentLicensePlace = licensePlace.value
                currentLicenseDate = licenseDate.value
                currentLicenseExpiry = licenseExpiry.value
                currentLicenseCategories = licenseCategories.value
                changeLicense.innerText = 'Изменить данные'
                cancelLicense.style = 'display: none'
            } else {
                element.style.color = 'red'
            }
            element.innerText = "\n" + response
        }

        let currentPassportNumber = passportNumber.value
        let currentPassportPlace = passportPlace.value
        let currentPassportDate = passportDate.value
        let currentPassportBirthDate = passportBirthDate.value
        let currentPassportBirthPlace = passportBirthPlace.value
        let currentLicenseNumber = licenseNumber.value
        let currentLicensePlace = licensePlace.value
        let currentLicenseDate = licenseDate.value
        let currentLicenseExpiry = licenseExpiry.value
        let currentLicenseCategories = licenseCategories.value

        showPassport.onclick = function () {
            if (passportForm.classList == 'passportForm') {
                passportForm.classList = 'passportForm--hidden'
                showPassportArrow.style.transform = 'rotate(0deg)'
            } else {
                showPassportArrow.style.transform = 'rotate(90deg)'
                passportForm.classList = 'passportForm'
            }
        }

        changePassport.onclick = function () {
            if (this.innerText == 'Изменить данные') {
                if (passportNumber.value == 'Нет данных') {
                    passportNumber.value = ''
                    passportPlace.value = ''
                    passportDate.value = ''
                    passportBirthDate.value = ''
                    passportBirthPlace.value = ''
                }
                invalidPassport.innerText = ''
                this.innerText = 'Сохранить изменения'
                cancelPassport.style = 'display: content'
                passportNumber.removeAttribute('disabled')
                passportPlace.removeAttribute('disabled')
                passportDate.removeAttribute('disabled')
                passportBirthDate.removeAttribute('disabled')
                passportBirthPlace.removeAttribute('disabled')
            } else {
                if (!passportNumber.value || !passportPlace.value || !passportDate.value || !passportBirthDate.value || !passportBirthPlace.value) {
                    invalidPassport.style.display = 'contents'
                    invalidPassport.style.color = 'red'
                    invalidPassport.innerText = '\nПожалуйста, заполните все поля'
                    return
                }
                let body = {
                    number: passportNumber.value,
                    place: passportPlace.value,
                    date: passportDate.value,
                    birthDate: passportBirthDate.value,
                    birthPlace: passportBirthPlace.value,
                }
                sendRequestPassport('POST', 'actions/mydocuments_passport.php', body, invalidPassport)
            }
        }

        cancelPassport.onclick = function () {
            passportNumber.value = currentPassportNumber
            passportPlace.value = currentPassportPlace
            passportDate.value = currentPassportDate
            passportBirthDate.value = currentPassportBirthDate
            passportBirthPlace.value = currentPassportBirthPlace
            this.style = 'display: none'
            changePassport.innerText = 'Изменить данные'
            invalidPassport.innerText = ''
            passportNumber.setAttribute('disabled', 'true')
            passportPlace.setAttribute('disabled', 'true')
            passportDate.setAttribute('disabled', 'true')
            passportBirthDate.setAttribute('disabled', 'true')
            passportBirthPlace.setAttribute('disabled', 'true')
        }

        showLicense.onclick = function () {
            if (licenseForm.classList == 'licenseForm') {
                licenseForm.classList = 'licenseForm--hidden'
                showLicenseArrow.style.transform = 'rotate(0deg)'
            } else {
                showLicenseArrow.style.transform = 'rotate(90deg)'
                licenseForm.classList = 'licenseForm'
            }
        }

        changeLicense.onclick = function () {
            if (this.innerText == 'Изменить данные') {
                if (licenseNumber.value == 'Нет данных') {
                    licenseNumber.value = ''
                    licensePlace.value = ''
                    licenseDate.value = ''
                    licenseExpiry.value = ''
                    licenseCategories.value = ''
                }
                invalidLicense.innerText = ''
                this.innerText = 'Сохранить изменения'
                cancelLicense.style = 'display: content'
                licenseNumber.removeAttribute('disabled')
                licensePlace.removeAttribute('disabled')
                licenseDate.removeAttribute('disabled')
                licenseExpiry.removeAttribute('disabled')
                licenseCategories.removeAttribute('disabled')
            } else {
                if (!licenseNumber.value || !licensePlace.value || !licenseDate.value || !licenseExpiry.value || !licenseCategories.value) {
                    invalidLicense.style.display = 'contents'
                    invalidLicense.style.color = 'red'
                    invalidLicense.innerText = '\nПожалуйста, заполните все поля'
                    return
                }
                let body = {
                    number: licenseNumber.value,
                    place: licensePlace.value,
                    date: licenseDate.value,
                    expiry: licenseExpiry.value,
                    categories: licenseCategories.value,
                }
                sendRequestLicense('POST', 'actions/mydocuments_license.php', body, invalidLicense)
            }
        }

        cancelLicense.onclick = function () {
            licenseNumber.value = currentLicenseNumber
            licensePlace.value = currentLicensePlace
            licenseDate.value = currentLicenseDate
            licenseExpiry.value = currentLicenseExpiry
            licenseCategories.value = currentLicenseCategories
            this.style = 'display: none'
            changeLicense.innerText = 'Изменить данные'
            invalidLicense.innerText = ''
            licenseNumber.setAttribute('disabled', 'true')
            licensePlace.setAttribute('disabled', 'true')
            licenseDate.setAttribute('disabled', 'true')
            licenseExpiry.setAttribute('disabled', 'true')
            licenseCategories.setAttribute('disabled', 'true')
        }
    </script>
    <script src="js/search.js"></script>
</body>
</html>
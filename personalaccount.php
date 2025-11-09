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
        .profileForm--hidden {
            display: none;
            animation: profileAni 300ms backwards;
        }

        .profileForm {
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

        #profileForm input {
            color: black;
            width: 97%;
            padding: 10px 0px 10px 10px;
            margin: 10px 0px;
            border: none;
            border-radius: 8px;
            background-color: rgb(235, 232, 232);
        }

        #passwordDiv {
            animation: profileAni 300ms ease-out;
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
                <div
                    style="position: absolute; width: 99px; height: 2px; margin-left: 9px; margin-top: 40px; background-color: white;">
                </div>
                <button style="margin: 0px 2px 0px 2px; transform: none; pointer-events: none;">Личный кабинет</button>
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
    <div class="container">
        <section>
            <center>
                <h2>Добро пожаловать, <?php echo $user['name']; ?></h2>
                <button class="blackButton" id="showProfile">Посмотреть профиль</button>
            </center>
            <div class="profileForm--hidden" id="profileForm">
                <span>Имя</span><br>
                <input type="text" value="<?php echo $user['name']; ?>" disabled><br>
                <span>Фамилия</span><br>
                <input type="text" value="<?php echo $user['lastname']; ?>" disabled><br>
                <span>Отчество</span><br>
                <input id="surname" type="text" value="<?php echo $user['surname']; ?>" disabled><br>
                <span>Email</span><button id="changeEmail" class="blackButton--small">Изменить</button>
                <button id="cancel" class="blackButton--small" style="display: none">Отмена</button>
                <br>
                <input id="email" type="text" value="<?php echo $user['email']; ?>" disabled>
                <small id="invalidEmail" style="display: none; color: red"></small><br>
                <span>Телефон</span><button id="changePhone" class="blackButton--small">Изменить</button>
                <button id="cancelPhone" class="blackButton--small" style="display: none">Отмена</button>
                <br>
                <input id="phone" type="text" value="<?php echo $user['phone']; ?>" disabled>
                <small id="invalidPhone" style="display: none; color: red"></small><br>
                <div id="passwordDiv" style="display: none">
                    <span id="currPassText">Текущий пароль</span>
                    <input id="currentPassword" type="password" placeholder="Текущий пароль"><br>
                    <span>Новый пароль</span>
                    <input id="newPassword" type="password" placeholder="Новый пароль"><br>
                    <span>Повторите пароль</span><br>
                    <input id="repeatPassword" type="password" placeholder="Повторите пароль"><br>
                </div>
                <small id="invalidPassword" style="display: none"></small>
                <button id="changePassword" class="blackButton--small" style="margin-left: 0;">Изменить пароль</button>
                <button id="cancelPassword" class="blackButton--small" style="display: none">Отмена</button>
            </div>
        </section>
    </div>
    </div>
    </div>
    <div class="footer">
        <p>&copy; 2025 ГосПортал. Все права защищены.</p>
    </div>
    <script>
        if (phone.value == '') {
            phone.value = 'Нет данных'
        }

        if (surname.value == '') {
            surname.value = 'Нет данных'
        }

        let currentUserEmail = email.value
        let currentUserPhone = phone.value

        async function sendRequestEmail(method, url, body, element) {
            const headers = {
                'Content-Type': 'application/json', // отправляем данные в виде json
            }
            element.style.display = 'contents'
            element.style.color = 'black'
            element.innerText = '\nЖду ответ от сервера...'
            let response = await fetch(url, {
                method: method,
                body: JSON.stringify(body),
                headers: headers,
            })

            response = await response.text()
            if (response == 'Неверный email' || response == 'Такой email уже существует') {
                element.style.color = 'red'
                element.innerText = "\n" + response
            } else {
                element.innerText = '\nКод подтверждения отправлен на адрес ' + email.value
                email.value = ''
                email.setAttribute('placeholder', 'Введите код подтверждения')
                changeEmail.innerText = 'Подтвердить email'
            }
        }

        async function sendRequestCode(method, url, body, element) {
            const headers = {
                'Content-Type': 'application/json', // отправляем данные в виде json
            }
            element.style.display = 'contents'
            element.style.color = 'black'
            element.innerText = '\nЖду ответ от сервера...'
            let response = await fetch(url, {
                method: method,
                body: JSON.stringify(body),
                headers: headers,
            })

            response = await response.text()
            if (response == 'Неверный код') {
                element.style.color = 'red'
                element.innerText = '\n' + response
            } else {
                currentUserEmail = response
                email.value = currentUserEmail
                element.style.color = 'green'
                element.innerText = '\nEmail изменён'

                email.setAttribute('disabled', 'true')
                email.removeAttribute('placeholder')

                changeEmail.innerText = 'Изменить'
                cancel.style = 'display: none'
            }

        }

        async function sendRequestPassword(method, url, body, element) {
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
            if (response == 'Пароль изменён') {
                newPassword.value = ''
                currentPassword.value = ''
                repeatPassword.value = ''
                element.style.color = 'green'
                passwordDiv.style = 'display: none'
                cancelPassword.style.display = 'none'
                changePassword.innerText = 'Изменить пароль'
            } else {
                element.style.color = 'red'
            }
            element.innerText = response + "\n"
        }

        async function sendRequestPhone(method, url, body, element) {
            const headers = {
                'Content-Type': 'application/json', // отправляем данные в виде json
            }
            element.style.display = 'contents'
            element.style.color = 'black'
            element.innerText = '\nЖду ответ от сервера...'
            let response = await fetch(url, {
                method: method,
                body: JSON.stringify(body),
                headers: headers,
            })

            response = await response.text()

            if (response == 'Неверный номер телефона' || response == 'Такой номер уже существует') {
                element.style.color = 'red'
            } else {
                if (phone.value == '') {
                    phone.value = 'Нет данных'
                }
                currentUserPhone = phone.value
                element.style.color = 'green'
                phone.setAttribute('disabled', 'true')
                phone.removeAttribute('placeholder')
                cancelPhone.style = 'display: none'
                changePhone.innerText = 'Изменить'
            }
            element.innerText = '\n' + response
        }

        changeEmail.onclick = function () {
            if (this.innerText == 'Подтвердить email') {
                let body = {
                    code: email.value
                }
                sendRequestCode('POST', '/../actions/personal_account_email_code_confirmation.php', body, invalidEmail)
            } else if (this.innerText == 'Изменить') {
                this.innerText = 'Подтвердить'
                cancel.style = 'display: content'
                email.removeAttribute('disabled')
                email.value = ''
                email.setAttribute('placeholder', 'Введите новый email')
            } else {
                if (email.value == currentUserEmail) {
                    this.innerText = 'Изменить'
                    cancel.style = 'display: none'
                    email.setAttribute('disabled', 'true')
                    return
                }
                let body = {
                    email: email.value
                }
                sendRequestEmail('POST', '/../actions/personal_account_email_code_confirmation.php', body, invalidEmail)
            }
        }

        showProfile.onclick = function () {
            form = document.getElementById('profileForm')
            if (form.classList == 'profileForm') {
                form.classList = 'profileForm--hidden'
                this.innerText = 'Посмотреть профиль'
            } else {
                form.classList = 'profileForm'
                this.innerText = 'Свернуть'
            }
        }

        cancel.onclick = function () {
            this.style = 'display: none'
            changeEmail.innerText = 'Изменить'
            email.setAttribute('disabled', 'true')
            email.value = currentUserEmail
            invalidEmail.innerText = ''
            invalidEmail.style.display = 'none'
        }

        changePassword.onclick = function () {
            if (this.innerText == 'Изменить пароль') {
                invalidPassword.style = 'display: none'
                passwordDiv.style.display = 'block'
                cancelPassword.style = 'display: content'
                this.innerText = 'Сохранить'
            } else {
                if (currentPassword.value == '' || newPassword.value == '' || repeatPassword.value == '') {
                    invalidPassword.innerText = 'Пароль не может быть пустым\n'
                    invalidPassword.style = 'display: contents; color: red'
                    return
                }
                body = {
                    newPass: newPassword.value,
                    currPass: currentPassword.value,
                    repPass: repeatPassword.value,
                }
                sendRequestPassword('POST', '/../actions/personal_account_change_password.php', body, invalidPassword)
            }
        }

        cancelPassword.onclick = function () {
            changePassword.innerText = 'Изменить пароль'
            passwordDiv.style = 'display: none'
            this.style.display = 'none'
            currentPassword.value = ''
            newPassword.value = ''
            repeatPassword.value = ''
            invalidPassword.style = 'display: none'
        }

        cancelPhone.onclick = function () {
            changePhone.innerText = 'Изменить'
            this.style.display = 'none'
            invalidPhone.style = 'display: none'
            phone.setAttribute('disabled', 'true')
            phone.removeAttribute('placeholder')
            phone.value = currentUserPhone
        }

        changePhone.onclick = function () {
            if (this.innerText == 'Изменить') {
                this.innerText = 'Сохранить'
                invalidPhone.style = 'display: none'
                cancelPhone.style = 'display: content'
                phone.value = ''
                phone.removeAttribute('disabled')
                phone.setAttribute('placeholder', 'Введите новый номер телефона')
            } else if (phone.value == currentUserPhone || (phone.value == '' && currentUserPhone == 'Нет данных')) {
                this.innerText = 'Изменить'
                cancelPhone.style.display = 'none'
                invalidPhone.style = 'display: none'
                phone.setAttribute('disabled', 'true')
                phone.removeAttribute('placeholder')
                phone.value = currentUserPhone
            } else {
                body = {
                    phone: phone.value,
                }
                sendRequestPhone('POST', '/../actions/personal_account_change_phone.php', body, invalidPhone)
            }
        }
    </script>
    <script src="js/search.js"></script>
</body>
</html>
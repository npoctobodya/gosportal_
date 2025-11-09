async function sendRequest(method, url, body = null) {
    const headers = {
        'Content-Type': 'application/json', // отправляем данные в виде json
    }

    let response = await fetch(url, {
        method: method,
        body: JSON.stringify(body),
        headers: headers,
    })

    let content = await response.json() // получаем ответ в виде json 

    let parsedArray = []; // массив занятых времён
    for (key in content) {
        parsedArray[key] = content[key]['time'] // нужное время лежит по цепочке key { time {ЗДЕСЬ} }
    }
    renderTimeSelect('timeValue', parsedArray)
}

// Обработчик клика по дню недели
function onClickEventListener(day) {
    day.addEventListener('click', () => {
        let date = document.querySelector('.calendar__day-number--selected')
        if (date !== null) {
            date.classList = ''
            date.classList.add('calendar__day-number')
        }
        date = (currentDate.getFullYear()) + '-' + (currentDate.getMonth() + 1) + '-' + day.innerText
        day.classList.add('calendar__day-number--selected');
        doctorValue = document.getElementById(document.querySelector('select').value).innerText
        body = {
            hospital: hospital,
            date: date,
            doctor: doctorValue,
            address: address,
        }
        sendRequest('POST', requestURL, body)
        renderSelectedDate(date)
        checkValuesExisting()
    });
}

// Инициализация календаря
function renderCalendar() {
    const currentYear = currentDate.getFullYear();
    const currentMonth = currentDate.getMonth();
    const currentDay = currentDate.getDate();

    document.querySelector('.calendar__month').innerText = months[currentMonth];
    document.querySelector('.calendar__year').innerText = currentYear;

    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    const dayNumbersContainer = document.querySelector('.calendar__day-numbers');
    dayNumbersContainer.innerHTML = ''; // Очистить предыдущие дни

    let week = document.createElement('div');
    week.classList.add('calendar__day-numbers-row');

    for (let i = 0; i < daysInMonth; i++) {
        let day = document.createElement('span');
        day.classList.add('calendar__day-number');
        day.innerText = i + 1;
        date = (currentDate.getFullYear()) + '-' + (currentDate.getMonth() + 1) + '-' + day.innerText
        if (date === document.querySelector('.selectedDate').innerText) {
            day.classList.add('calendar__day-number--selected');
            // если день недели меньше текущего то день недоступен
        } else if (day.innerText < currentDay && currentYear === new Date().getFullYear() && currentMonth === new Date().getMonth()) {
            day.classList.add('calendar__day-number--disabled');
            // если время дня >= 16 то день недоступен
        } else if (day.innerText == currentDay && new Date().getHours() >= 16 && currentMonth === new Date().getMonth()) {
            day.classList.add('calendar__day-number--disabled');
        } else {
            onClickEventListener(day)
        }
        week.append(day);
        // Если неделя закончилась или это последний день месяца, добавляем неделю в контейнер
        if (new Date(currentYear, currentMonth, i + 1).getDay() === 0 || i === daysInMonth - 1) {
            dayNumbersContainer.append(week);
            week = document.createElement('div');
            week.classList.add('calendar__day-numbers-row');
        }
    }
}

function renderSelectedDate(date) {
    document.querySelector('.selectedDate').innerText = date;
}

function renderTimeSelect(cssClass, timeValueDisabled = null) {
    const timeNumbersContainer = document.querySelector('.timeSelect');
    timeNumbersContainer.innerHTML = ''; // Очистить предыдущие времена
    checkValuesExisting()

    let timeArray = ['8:15', '8:30', '8:45', '9:00',
        '9:15', '9:30', '9:45', '10:00',
        '10:15', '10:30', '10:45', '11:00',
        '11:15', '11:30', '11:45', '12:00',
        '12:15', '12:30', '12:45', '13:00',
        '13:15', '13:30', '13:45', '14:00',
        '14:15', '14:30', '14:45', '15:00',
        '15:15', '15:30', '15:45', '16:00']
    let timeRow = document.createElement('div')
    timeRow.classList.add('timeRow')

    for (let i = 0; i < timeArray.length; i++) {
        let time = document.createElement('span');
        time.classList.add(cssClass);
        h = new Date().getHours()
        m = new Date().getMinutes()
        t = h * 60 + m
        str = Number(timeArray[i].slice(0, -3)) * 60 + Number(timeArray[i].slice(-2))
        selDate = document.querySelector('.calendar__day-number--selected')
        if (selDate !== null) {
            if (selDate.innerText == (new Date().getDate()) && (currentDate.getMonth() == new Date().getMonth()) && t >= str) {
                time.classList = ''
                time.classList.add('timeValue--disabled')
            }
        }
        if (timeValueDisabled !== null) { // проверка на уже занятое время
            timeValueDisabled.forEach(element => {
                if (element == timeArray[i]) {
                    time.classList = ''
                    time.classList.add('timeValue--disabled')
                }
            });
        }
        if (time.classList == 'timeValue') { // обработчик клика для отрисовки границ выбранного времени
            time.addEventListener('click', () => {
                let old = document.querySelector('.timeValue--selected')
                if (old !== null) {
                    old.classList = ''
                    old.classList.add('timeValue')
                }
                time.classList = ''
                time.classList.add('timeValue--selected')
                checkValuesExisting()
            })
        }
        time.innerText = timeArray[i];
        timeRow.append(time);
        if ((i + 1) % 5 == 0 || (i + 1) == timeArray.length) { // разделяем строки (по умолчанию по 5 времён в строке)
            timeNumbersContainer.append(timeRow)
            timeRow = document.createElement('div')
            timeRow.classList.add('timeRow')
        }
    }
}
// проверка значений для отрисовки нужного состояния кнопки
function checkValuesExisting() {
    date = document.querySelector('.selectedDate')
    button = document.querySelector('.zapisButton--disabled')

    if (date == null) {
        if (button != null) {
            return
        }
        button = document.querySelector('.zapisButton')
        button.classList = ''
        button.classList.add('zapisButton--disabled')
        return
    }
    time = document.querySelector('.timeValue--selected')
    if (time == null) {
        if (button != null) {
            return
        }
        button = document.querySelector('.zapisButton')
        button.classList = ''
        button.classList.add('zapisButton--disabled')
        return
    }
    if (button == null) {
        return
    }

    button.classList = ''
    button.classList.add('zapisButton')
}
const type = 'Запись к врачу'
const requestURL = '/../actions/zapis_doctor_check.php'
const months = ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
let currentDate = new Date();
// увеличение переменной месяца до декабря для проверки работы календаря в следующем году
//currentDate.setMonth(currentDate.getMonth() + 8);
const currentMonth = currentDate.getMonth();
const currentYear = currentDate.getFullYear();
let selectedDate = `${currentYear}-${(currentMonth + 1)}-${currentDate.getDate()}`
renderCalendar();
renderTimeSelect('timeValue--disabled');

// Обработчик клика на кнопку нового / старого месяца
document.getElementById('nextMonthButton').addEventListener('click', () => {
    document.getElementById('imgButton').style.cssText = 'transform: rotate(180deg);';
    if (currentDate.getMonth() === currentMonth) {
        currentDate.setMonth(currentMonth + 1);
        if (currentDate.getFullYear() === currentYear) {
            currentDate.setFullYear(currentYear);
        } else {
            currentDate.setFullYear(currentYear + 1);
        }
    } else {
        document.getElementById('imgButton').style.cssText = 'transform: rotate(0deg);';
        currentDate.setMonth(currentMonth);
        currentDate.setFullYear(currentYear);
    }
    renderCalendar();
});

// Обработчик изменения значения врача
document.querySelector('select').addEventListener('change', () => {
    let date = document.querySelector('.selectedDate').innerText
    doctorValue = document.getElementById(document.querySelector('select').value).innerText
    body = {
        hospital: hospital,
        date: date,
        doctor: doctorValue,
        address: address,
    }
    sendRequest('POST', requestURL, body)
});

// Обработчик отправки данных в форму
document.getElementById('submitButton').addEventListener('click', (event) => {
    if (document.getElementById('submitButton').classList == 'zapisButton--disabled') { // если кнопка недоступна, ничего не делаем
        event.preventDefault()
    } else {
        document.getElementById('doctorSubmit').value = document.getElementById(document.querySelector('select').value).innerText
        document.getElementById('dateSubmit').value = document.querySelector('.selectedDate').innerText
        document.getElementById('timeSubmit').value = document.querySelector('.timeValue--selected').innerText
        document.getElementById('userSubmit').value = user
        document.getElementById('hospitalSubmit').value = hospital
        document.getElementById('addressSubmit').value = address
    }
})
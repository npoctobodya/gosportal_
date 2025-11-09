const searchInput = document.getElementById('search');
const searchList = document.querySelector('.search-list');
const searchListLi = document.querySelectorAll('.search-list li');
// Показываем/скрываем список при фокусе
searchInput.addEventListener('focus', function () {
    searchList.style.display = 'block';
});

// Скрываем список при клике вне поля поиска
document.addEventListener('click', function (e) {
    if (!e.target.closest('.search-container')) {
        searchList.style.display = 'none';
    }
});
document.querySelector('#search').oninput = function () {
    let val = this.value.trim().toLowerCase()
    if (val != '') {
        searchListLi.forEach(function (elem) {
            if (elem.innerText.toLowerCase().search(val) == -1) {
                elem.style.display = 'none'
            } else {
                elem.style.display = 'list-item'
            }
        })
    } else {
        searchListLi.forEach(function (elem) {
            elem.style.display = 'list-item'
        })
    }
}
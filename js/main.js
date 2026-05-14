let menuButton = document.querySelector('.menuButton');
let menuBox = document.querySelector('.menuBox');

menuButton.addEventListener('click', (e) => {
    e.stopPropagation();
    menuButton.classList.toggle('active');
    menuBox.classList.toggle('active');
});

document.addEventListener('click', (event) => {
    if (menuBox.classList.contains('active')) {
        if (!menuBox.contains(event.target) && !menuButton.contains(event.target)) {
            menuBox.classList.remove('active');
            menuButton.classList.remove('active');
        }
    }
});
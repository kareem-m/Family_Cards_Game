const card = document.getElementById('main-card');
const frontImg = document.getElementById('card-front-img');
const pointButton = document.querySelector(".pointButton");
const moveButton = document.querySelector(".moveButton");
const scoreDiv = document.querySelector(".score");

card.addEventListener('click', () => {
    if (card.classList.contains('flip')) {
        card.classList.remove('flip');
        pointButton.classList.remove('active');
        moveButton.classList.remove('active');
    } else {
        const randomIndex = Math.floor(Math.random() * 71) + 1;
        const newImagePath = `img/cards/card (${randomIndex}).png`;
        
        frontImg.src = newImagePath;

        frontImg.onload = () => {
            card.classList.add('flip');
            pointButton.classList.add('active');
            moveButton.classList.add('active');
        };
    }
});

pointButton.addEventListener("click", () => {
    let currentScore = parseInt(scoreDiv.innerText.replace("Score: ", "")) || 0;
    scoreDiv.innerText = `Score: ${currentScore + 1}`;

    fetch("updateScore.php");
});


moveButton.addEventListener("click", () => {
    card.classList.remove('flip');

    pointButton.classList.remove('active');
    moveButton.classList.remove('active');

    setTimeout(() => {
        frontImg.src = `img/moveCard.png`;

        frontImg.onload = () => {
            card.classList.add('flip');
        };
    }, 600);
});
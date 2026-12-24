function checkHead(btn) {
    const phrases = [
        "Диагноз: всё ок, просто тыкаешь не туда",
        "Ошибка: мозг не найден (шутка)",
        "Срочно нужен кофе или сон!",
        "Обороты в норме, жми красную кнопку"
    ];
    const randomPhrase = phrases[Math.floor(Math.random() * phrases.length)];
    btn.innerText = randomPhrase;
}
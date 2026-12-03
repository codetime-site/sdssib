

 <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Ошибка с головой</title>
    <style>
        :root {
            --bg-color: #121212;
            --text-color: #f0f0f0;
            --accent-color: #ff4757;
            --btn-bg: #2f3542;
            --btn-hover: #ff4757;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            overflow: hidden;
        }

        .container {
            max-width: 600px;
            animation: fadeIn 0.8s ease-out;
        }

        .error-code {
            font-size: 8rem;
            font-weight: 900;
            color: var(--accent-color);
            line-height: 1;
            position: relative;
            display: inline-block;
            animation: wobble 3s infinite ease-in-out;
        }

        .rpm-badge {
            font-size: 1.2rem;
            background: #2f3542;
            color: #ffa502;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 20px;
            font-family: monospace;
            border: 1px solid #ffa502;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 15px;
        }

        p {
            font-size: 1.1rem;
            color: #a4b0be;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 28px;
            font-size: 1rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
            background-color: var(--accent-color);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn:hover {
            transform: scale(1.05);
            background-color: #ff6b81;
        }

        .btn-secondary {
            background-color: var(--btn-bg);
        }

        .btn-secondary:hover {
            background-color: #57606f;
        }

        @keyframes wobble {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="error-code">404</div>
        <br>
        <div class="rpm-badge">⚠️ 404 об/мин — Перегрев извилин</div>
        
        <h1>У тебя с головой не в порядке!</h1>
        <p>
            Похоже, ты свернул не туда. Такой страницы не существует, но раз уж ты здесь — выдохни, сбавь обороты и возвращайся в реальность.
        </p>

        <div class="buttons">
            <a href="/" class="btn">Пошли на главную страничку</a>
            <button class="btn btn-secondary" onclick="checkHead(this)">Проверить голову</button>
        </div>
    </div>

    <script>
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
    </script>

</body>
</html>


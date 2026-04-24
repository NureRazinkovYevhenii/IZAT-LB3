<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вхід - Система голосування</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container">
        <article style="max-width: 500px; margin: 40px auto;">
            <hgroup>
                <h2>Вхід</h2>
                <h3>Авторизуйтесь для створення опитувань</h3>
            </hgroup>

            <?php if (!empty($error)): ?>
                <div style="color: #d81b60; margin-bottom: 1rem;">
                    <strong>Помилка:</strong> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <label for="username">Логін</label>
                <input type="text" id="username" name="username" required autocomplete="username">

                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">

                <button type="submit">Увійти</button>
            </form>

            <footer>
                <p style="margin-bottom: 0;">Немає акауннта? <a href="/register">Створити</a></p>
            </footer>
        </article>
    </main>
</body>
</html>
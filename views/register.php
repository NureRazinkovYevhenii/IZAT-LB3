<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Реєстрація - Система голосування</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container">
        <article style="max-width: 500px; margin: 40px auto;">
            <hgroup>
                <h2>Реєстрація</h2>
                <h3>Створіть новий акаунт</h3>
            </hgroup>

            <?php if (!empty($error)): ?>
                <div style="color: #d81b60; margin-bottom: 1rem;">
                    <strong>Помилка:</strong> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="/register" method="POST">
                <label for="username">Логін</label>
                <input type="text" id="username" name="username" required autocomplete="off">

                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Зареєструватися</button>
            </form>

            <footer>
                <p style="margin-bottom: 0;">Вже маєте акаунт? <a href="/login">Увійти</a></p>
            </footer>
        </article>
    </main>
</body>
</html>
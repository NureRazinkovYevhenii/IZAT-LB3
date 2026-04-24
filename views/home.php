<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Головна - Система голосування</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container">
        <nav style="margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
            <ul>
                <li><strong>Система голосування</strong></li>
            </ul>
            <ul>
                <?php if ($user): ?>
                    <li>Привіт, <strong><?= htmlspecialchars($user->username) ?></strong>!</li>
                    <li><a href="/create" role="button">Створити опитування</a></li>
                    <li><a href="/logout" class="secondary">Вийти</a></li>
                <?php else: ?>
                    <li><a href="/login">Увійти</a></li>
                    <li><a href="/register" role="button" class="outline">Реєстрація</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <h2>Останні опитування</h2>
        
        <?php if (empty($polls)): ?>
            <p>Поки що немає жодного опитування. Будьте першим!</p>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($polls as $poll): ?>
                    <article>
                        <header>
                            <strong><?= htmlspecialchars($poll->question) ?></strong>
                        </header>
                        <a href="/poll?id=<?= $poll->id ?>" role="button" class="outline">Переглянути / Голосувати</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
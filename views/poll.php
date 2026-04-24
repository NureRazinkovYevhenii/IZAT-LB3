<?php
// Рахуємо загальну кількість голосів для обчислення відсотків
$totalVotes = 0;
foreach ($poll->options as $option) {
    $totalVotes += $option->votesCount;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($poll->question) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <style>
        .progress-bg { background-color: #e2e8f0; border-radius: 4px; height: 12px; width: 100%; overflow: hidden; margin-top: 5px; }
        .progress-fill { background-color: #1095c1; height: 100%; transition: width 0.4s ease; }
    </style>
</head>
<body>
    <main class="container">
        <nav>
            <ul><li><a href="/">← На головну</a></li></ul>
        </nav>

        <article style="max-width: 600px; margin: 20px auto;">
            <h2 style="margin-bottom: 1rem;"><?= htmlspecialchars($poll->question) ?></h2>

            <?php if (!$user): ?>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem; border-left: 4px solid #1095c1;">
                    Щоб проголосувати в цьому опитуванні, будь ласка, <a href="/login">увійдіть</a> або <a href="/register">зареєструйтесь</a>.
                </div>
            <?php endif; ?>

            <?php if ($hasVoted || !$user): ?>
                
                <p><strong>Результати (Всього голосів: <?= $totalVotes ?>):</strong></p>
                
                <?php foreach ($poll->options as $option): ?>
                    <?php 
                        $percent = $totalVotes > 0 ? round(($option->votesCount / $totalVotes) * 100) : 0; 
                    ?>
                    <div style="margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span><?= htmlspecialchars($option->optionText) ?></span>
                            <strong><?= $option->votesCount ?> (<?= $percent ?>%)</strong>
                        </div>
                        <div class="progress-bg">
                            <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>

                <form action="/vote" method="POST">
                    <input type="hidden" name="poll_id" value="<?= $poll->id ?>">
                    <fieldset>
                        <?php foreach ($poll->options as $option): ?>
                            <label>
                                <input type="radio" name="option_id" value="<?= $option->id ?>" required>
                                <?= htmlspecialchars($option->optionText) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                    <button type="submit">Проголосувати</button>
                </form>

            <?php endif; ?>
        </article>
    </main>
</body>
</html>
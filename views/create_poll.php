<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Створити опитування</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container">
        <nav>
            <ul><li><a href="/">← На головну</a></li></ul>
        </nav>

        <article style="max-width: 600px; margin: 20px auto;">
            <h2>Нове опитування</h2>

            <?php if (!empty($error)): ?>
                <div style="color: #d81b60; margin-bottom: 1rem;">
                    <strong>Помилка:</strong> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="/create" method="POST">
                <label for="question">Питання</label>
                <input type="text" id="question" name="question" required>

                <fieldset id="options-container">
                    <legend>Варіанти відповіді (мінімум 2)</legend>
                    <input type="text" name="options[]" placeholder="Варіант 1" required>
                    <input type="text" name="options[]" placeholder="Варіант 2" required>
                </fieldset>

                <button type="button" id="add-option" class="secondary outline" style="margin-bottom: 1rem;">
                    + Додати варіант
                </button>

                <button type="submit">Створити опитування</button>
            </form>
        </article>
    </main>

    <script>
        document.getElementById('add-option').addEventListener('click', function() {
            const container = document.getElementById('options-container');
            const currentInputs = container.querySelectorAll('input').length;
            
            const newInput = document.createElement('input');
            newInput.type = 'text';
            newInput.name = 'options[]';
            newInput.placeholder = 'Варіант ' + (currentInputs + 1);
            newInput.required = true;
            
            container.appendChild(newInput);
        });
    </script>
</body>
</html>
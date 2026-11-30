<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>List of Jokes</title>
</head>
<body>
    <?php if (isset($error)): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif (isset($jokes)): ?>
        <?php foreach ($jokes as $joke): ?>
            <blockquote style="border-left: 3px solid #ccc; padding-left: 10px; margin: 10px 0;">
                <p>
                    <?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </blockquote>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
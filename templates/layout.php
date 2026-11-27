<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::escape($title) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
    <script src="/assets/app.js" defer></script>
</head>
<body>
    <?php $isNewPlan = $template === 'plans/form' && $data['action'] === '/plans'; ?>
    <main class="page<?= $isNewPlan ? ' page--new-plan' : '' ?>">
        <?php if ($template === 'home' && Session::userId() !== null): ?>
            <form class="logout" method="post" action="/logout">
                <input type="hidden" name="csrf_token" value="<?= View::escape(Csrf::token()) ?>">
                <button type="submit">Выйти</button>
            </form>
        <?php endif; ?>
        <?php require $templatePath; ?>
    </main>
</body>
</html>

<section class="form-panel">
    <h1><?= View::escape($title) ?></h1>
    <form class="plan-form" method="post" action="/login">
        <input type="hidden" name="csrf_token" value="<?= View::escape($data['csrf']) ?>">
        <p>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="username"
                   value="<?= View::escape($data['email']) ?>" required>
            <?php if (isset($data['errors']['email'])): ?>
                <span role="alert"><?= View::escape($data['errors']['email']) ?></span>
            <?php endif; ?>
        </p>
        <p>
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
            <?php if (isset($data['errors']['password'])): ?>
                <span role="alert"><?= View::escape($data['errors']['password']) ?></span>
            <?php endif; ?>
        </p>
        <button type="submit">Войти</button>
    </form>
    <p class="auth-link"><a href="/register">Зарегистрироваться</a></p>
</section>

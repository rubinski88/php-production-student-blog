<h1>Вход</h1>
<?php if ($error !== ''): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/login">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <label>Почта <input required type="email" name="email" autocomplete="username"></label>
    <label>Пароль <input required type="password" name="password" autocomplete="current-password"></label>
    <button>Войти</button>
</form>

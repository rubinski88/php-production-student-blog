<!doctype html>
<html lang="ru">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<nav><a href="/">Блог</a> <a href="/contacts">Контакты</a>
<?php if (isset($_SESSION['user'])): ?>
    <span><?= e($_SESSION['user']['nickname']) ?></span>
    <form method="post" action="/logout">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <button>Выйти</button>
    </form>
<?php else: ?>
    <a href="/login">Войти</a>
<?php endif; ?>
</nav>
<main><?php require $template; ?></main>
</html>

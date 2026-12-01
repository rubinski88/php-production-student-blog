<h1>Статьи</h1>
<?php foreach ($articles as $item): ?>
    <h2><a href="/articles/<?= e($item->getId()) ?>"><?= e($item->getName()) ?></a></h2>
<?php endforeach; ?>

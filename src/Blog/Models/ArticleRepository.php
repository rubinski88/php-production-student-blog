<?php
declare(strict_types=1);

namespace Blog\Models;

use PDO;

final class ArticleRepository
{
    private ArticleMapper $mapper;

    public function __construct(PDO $connection)
    {
        $this->mapper = new ArticleMapper($connection);
    }

    /** @return list<Article> */
    public function getAll(): array
    {
        return $this->mapper->getAll();
    }

    public function getById(int $id): ?Article
    {
        return $this->mapper->getById($id);
    }
}

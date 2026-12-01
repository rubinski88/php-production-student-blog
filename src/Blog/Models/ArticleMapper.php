<?php
declare(strict_types=1);

namespace Blog\Models;

use PDO;

final class ArticleMapper
{
    public function __construct(private PDO $connection)
    {
    }

    /** @return list<Article> */
    public function getAll(): array
    {
        $statement = $this->connection->query(
            'SELECT id, author_id, name, text FROM articles ORDER BY created_at DESC, id DESC'
        );

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    public function getById(int $id): ?Article
    {
        $statement = $this->connection->prepare(
            'SELECT id, author_id, name, text FROM articles WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $this->hydrate($row);
    }

    /** @param array{id: int|string, author_id: int|string, name: string, text: string} $row */
    private function hydrate(array $row): Article
    {
        return new Article($row['name'], $row['text'], (int) $row['author_id'], (int) $row['id']);
    }
}

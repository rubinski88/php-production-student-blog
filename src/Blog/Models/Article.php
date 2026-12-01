<?php
declare(strict_types=1);

namespace Blog\Models;

final class Article
{
    public function __construct(
        private string $name,
        private string $text,
        private int $authorId,
        private ?int $id = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAuthorId(): int
    {
        return $this->authorId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getText(): string
    {
        return $this->text;
    }
}

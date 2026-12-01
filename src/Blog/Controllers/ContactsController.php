<?php
declare(strict_types=1);

namespace Blog\Controllers;

final class ContactsController
{
    /** @return array{title: string, template: string} */
    public function show(string $templates): array
    {
        return ['title' => 'Контакты', 'template' => $templates . '/contacts.php'];
    }
}

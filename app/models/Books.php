<?php

require_once __DIR__ . '/Model.php';

class Books extends Model
{
    private const SELECT_BOOKS = 'SELECT books.id, books.title, books.author, books.isbn,
        books.publisher, books.publish_year, books.description,
        books.available_copies AS available, books.total_copies AS total,
        categories.name AS category
        FROM books LEFT JOIN categories ON categories.id = books.category_id
        WHERE books.deleted_at IS NULL';

    public function all(): array
    {
        return self::$connection->query(self::SELECT_BOOKS . ' ORDER BY books.id')
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array
    {
        $statement = self::$connection->prepare(self::SELECT_BOOKS . ' AND books.id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();

        return $statement->get_result()->fetch_assoc();
    }
}

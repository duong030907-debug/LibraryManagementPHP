<?php

require_once __DIR__ . '/Model.php';

class Books extends Model
{
    private const SELECT_BOOKS = 'SELECT books.id, books.title, books.author, books.isbn,
        books.publisher, books.publish_year, books.description,
        books.available_copies AS available, books.total_copies AS total,
        categories.id AS category_id, categories.name AS category_name
        FROM books
        LEFT JOIN book_categories ON book_categories.book_id = books.id
        LEFT JOIN categories
            ON categories.id = book_categories.category_id AND categories.deleted_at IS NULL
        WHERE books.deleted_at IS NULL';

    public function all(): array
    {
        $result = self::$connection->query(self::SELECT_BOOKS . ' ORDER BY books.id, categories.name, categories.id');

        return $this->collectBooks($result);
    }

    public function find(int $id): ?array
    {
        $statement = self::$connection->prepare(
            self::SELECT_BOOKS . ' AND books.id = ? ORDER BY categories.name, categories.id'
        );
        $statement->bind_param('i', $id);
        $statement->execute();

        return $this->collectBooks($statement->get_result())[0] ?? null;
    }

    private function collectBooks(mysqli_result $result): array
    {
        $books = [];
        while ($row = $result->fetch_assoc()) {
            $id = $row['id'];
            $categoryId = $row['category_id'];
            $categoryName = $row['category_name'];

            if (!isset($books[$id])) {
                unset($row['category_id'], $row['category_name']);
                $books[$id] = $row;
                $books[$id]['categories'] = [];
            }

            if ($categoryId !== null) {
                $books[$id]['categories'][] = ['id' => $categoryId, 'name' => $categoryName];
            }
        }

        return array_values($books);
    }
}

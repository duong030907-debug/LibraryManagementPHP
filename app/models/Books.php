<?php

require_once __DIR__ . '/Model.php';

class Books extends Model
{
    private const SELECT_BOOKS = 'SELECT books.id, books.title, books.author, books.isbn,
        books.publisher, books.publish_year, books.cover_type, books.description,
        books.available_copies AS available, books.total_copies AS total,
        categories.id AS category_id, categories.name AS category_name
        FROM books
        LEFT JOIN book_categories ON book_categories.book_id = books.id
        LEFT JOIN categories
            ON categories.id = book_categories.category_id AND categories.deleted_at IS NULL
        WHERE books.deleted_at IS NULL';

    public function all(): array
    {
        $statement = self::$connection->prepare(
            self::SELECT_BOOKS . ' ORDER BY books.id, categories.name, categories.id'
        );
        $statement->execute();

        return $this->allBookWithCategories($statement->get_result());
    }

    public function find($id): ?array
    {
        $statement = self::$connection->prepare(
            self::SELECT_BOOKS . ' AND books.id = ? ORDER BY categories.name, categories.id'
        );
        $statement->bind_param('i', $id);
        $statement->execute();

        return $this->allBookWithCategories($statement->get_result())[0] ?? null;
    }

    public function edit(
        int $id,
        string $isbn,
        string $title,
        string $author,
        ?string $publisher,
        ?int $publishYear,
        ?string $description,
        ?string $imagePath,
        array $categoryIds
    ): void {
        $connection = self::$connection;
        if (!$connection->begin_transaction()) {
            throw new RuntimeException($connection->error);
        }

        try {
            $book = $connection->prepare('SELECT id FROM books WHERE id = ? FOR UPDATE');
            $book->bind_param('i', $id);
            $book->execute();

            if ($book->get_result()->fetch_assoc() === null) {
                throw new OutOfBoundsException("Book $id does not exist.");
            }

            $update = $connection->prepare(
                'UPDATE books
                 SET isbn = ?, title = ?, author = ?, publisher = ?, publish_year = ?,
                     description = ?, image_path = ?
                 WHERE id = ?'
            );
            $update->bind_param('ssssissi', $isbn, $title, $author, $publisher, $publishYear, $description, $imagePath, $id);
            if (!$update->execute()) {
                throw new RuntimeException($update->error);
            }

            $removeCategories = $connection->prepare('DELETE FROM book_categories WHERE book_id = ?');
            $removeCategories->bind_param('i', $id);
            if (!$removeCategories->execute()) {
                throw new RuntimeException($removeCategories->error);
            }

            $addCategory = $connection->prepare('INSERT INTO book_categories (book_id, category_id) VALUES (?, ?)');
            $addCategory->bind_param('ii', $id, $categoryId);
            foreach (array_unique($categoryIds) as $categoryId) {
                if (!$addCategory->execute()) {
                    throw new RuntimeException($addCategory->error);
                }
            }

            if (!$connection->commit()) {
                throw new RuntimeException($connection->error);
            }
        } catch (Throwable $error) {
            $connection->rollback();
            throw $error;
        }
    }

    private function allBookWithCategories(mysqli_result $result): array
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

<?php

require_once __DIR__ . '/Model.php';

class Books extends Model
{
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
        $connection->begin_transaction();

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
            $update->execute();

            $removeCategories = $connection->prepare('DELETE FROM book_categories WHERE book_id = ?');
            $removeCategories->bind_param('i', $id);
            $removeCategories->execute();

            $addCategory = $connection->prepare('INSERT INTO book_categories (book_id, category_id) VALUES (?, ?)');
            $addCategory->bind_param('ii', $id, $categoryId);
            foreach (array_unique($categoryIds) as $categoryId) {
                $addCategory->execute();
            }

            $connection->commit();
        } catch (Throwable $error) {
            $connection->rollback();
            throw $error;
        }
    }

    private function allBookWithCategories(mysqli_result $result): array
    {

    }
}

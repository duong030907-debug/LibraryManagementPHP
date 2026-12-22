<?php

require_once __DIR__ . '/Model.php';

class Reviews extends Model
{
    public function forBook(int $bookId): array
    {
        $statement = self::$connection->prepare(
            'SELECT reviewer_name, rating, comment, review_date FROM reviews
             WHERE book_id = ? AND deleted_at IS NULL ORDER BY review_date DESC, user_id'
        );
        $statement->bind_param('i', $bookId);
        $statement->execute();

        return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

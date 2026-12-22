<?php

require_once __DIR__ . '/Model.php';

class Reviews extends Model
{
    public function canReview(int $bookId, int $userId): bool
    {
        return (bool) $this->execute("SELECT id FROM borrow_records WHERE book_id = ? AND user_id = ?
            AND status IN ('RETURNED', 'RETURNED_LATE') AND deleted_at IS NULL LIMIT 1",
            [$bookId, $userId])->get_result()->fetch_assoc();
    }

    public function own(int $bookId, int $userId): ?array
    {
        return $this->execute('SELECT rating, comment FROM reviews WHERE book_id = ? AND user_id = ? AND deleted_at IS NULL',
            [$bookId, $userId])->get_result()->fetch_assoc() ?: null;
    }

    public function save(int $bookId, int $userId, string $name, int $rating, string $comment): void
    {
        if ($rating < 1 || $rating > 10 || !preg_match('/^.{1,1000}$/usD', $comment)) {
            throw new DomainException('Điểm phải từ 1–10 và bình luận từ 1–1.000 ký tự.');
        }
        $this->transaction(function () use ($bookId, $userId, $name, $rating, $comment) {
            $book = $this->execute('SELECT id FROM books WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$bookId])->get_result()->fetch_assoc();
            if (!$book || !$this->canReview($bookId, $userId)) {
                throw new DomainException('Bạn chỉ có thể đánh giá sách đã mượn và trả.');
            }
            $this->execute('INSERT INTO reviews (book_id, user_id, reviewer_name, rating, comment, review_date)
                VALUES (?, ?, ?, ?, ?, CURRENT_DATE) ON DUPLICATE KEY UPDATE reviewer_name = VALUES(reviewer_name),
                rating = VALUES(rating), comment = VALUES(comment), review_date = CURRENT_DATE, deleted_at = NULL',
                [$bookId, $userId, $name, $rating, $comment]);
        });
    }

    public function search(string $query): array
    {
        $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        return $this->execute("SELECT reviews.*, books.title FROM reviews JOIN books ON books.id = reviews.book_id
            WHERE reviews.deleted_at IS NULL AND books.deleted_at IS NULL AND (title LIKE ? ESCAPE '!' OR reviewer_name LIKE ? ESCAPE '!'
            OR comment LIKE ? ESCAPE '!') ORDER BY review_date DESC, book_id, user_id",
            [$pattern, $pattern, $pattern])->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function remove(int $bookId, int $userId): void
    {
        $this->execute('UPDATE reviews SET deleted_at = CURRENT_TIMESTAMP WHERE book_id = ? AND user_id = ?
            AND deleted_at IS NULL', [$bookId, $userId]);
    }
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

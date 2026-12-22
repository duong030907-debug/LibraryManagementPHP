<?php

require_once __DIR__ . '/Model.php';

class BorrowRecords extends Model
{
    private const SELECT_RECORDS = "SELECT r.id, r.user_id, r.book_id, r.borrow_date, r.due_date,
        r.return_date, r.status, r.notes, r.fine_amount, r.fine_paid,
        CASE WHEN r.user_id = ? THEN r.pickup_code END AS pickup_code,
        CASE WHEN r.user_id = ? THEN r.return_code END AS return_code,
        b.title, b.author, u.full_name, u.username,
        (r.status = 'ACTIVE' AND r.due_date < CURRENT_DATE) AS overdue
        FROM borrow_records r JOIN books b ON b.id = r.book_id
        JOIN users u ON u.id = r.user_id WHERE r.deleted_at IS NULL";

    public function search(int $userId, bool $allUsers, string $mode, string $query): array
    {
        $sql = self::SELECT_RECORDS . ' AND (? = 1 OR r.user_id = ?)';
        if ($mode === 'active') {
            $sql .= " AND r.status IN ('PENDING', 'ACTIVE')";
        } elseif ($mode === 'overdue') {
            $sql .= " AND r.status = 'ACTIVE' AND r.due_date < CURRENT_DATE";
        }
        $manage = (int) $allUsers;
        $code = ltrim($query, '#');
        $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        if ($query !== '') {
            $sql .= " AND (b.title LIKE ? ESCAPE '!' OR u.full_name LIKE ? ESCAPE '!' OR u.username LIKE ? ESCAPE '!'
                OR CAST(r.id AS CHAR) = ? OR (r.user_id = ? AND (r.pickup_code = ? OR r.return_code = ?)))";
        }
        $statement = self::$connection->prepare($sql . ' ORDER BY r.borrow_date DESC, r.id DESC');
        if ($query === '') {
            $statement->bind_param('iiii', $userId, $userId, $manage, $userId);
        } else {
            $statement->bind_param('iiiissssiss', $userId, $userId, $manage, $userId,
                $pattern, $pattern, $pattern, $code, $userId, $code, $code);
        }
        $statement->execute();
        return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function findVisible(int $id, int $userId, bool $allUsers): ?array
    {
        $manage = (int) $allUsers;
        $statement = self::$connection->prepare(self::SELECT_RECORDS . ' AND r.id = ? AND (? = 1 OR r.user_id = ?)');
        $statement->bind_param('iiiii', $userId, $userId, $id, $manage, $userId);
        $statement->execute();
        return $statement->get_result()->fetch_assoc() ?: null;
    }
}

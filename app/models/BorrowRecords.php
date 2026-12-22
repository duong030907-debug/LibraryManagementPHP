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

    public function search(int $userId, bool $allUsers, string $mode, string $query, bool $staffSearch = false): array
    {
        $sql = self::SELECT_RECORDS . ' AND (? = 1 OR r.user_id = ?)';
        if ($mode === 'active') {
            $sql .= " AND r.status IN ('PENDING', 'ACTIVE')";
        } elseif ($mode === 'overdue') {
            $sql .= " AND r.status = 'ACTIVE' AND r.due_date < CURRENT_DATE";
        }
        $manage = (int) $allUsers;
        $codeSearch = (int) ($allUsers && $staffSearch);
        $code = ltrim($query, '#');
        $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        if ($query !== '') {
            $sql .= " AND (b.title LIKE ? ESCAPE '!' OR u.full_name LIKE ? ESCAPE '!' OR u.username LIKE ? ESCAPE '!'
                OR CAST(r.id AS CHAR) = ? OR ((? = 1 OR r.user_id = ?) AND (r.pickup_code = ? OR r.return_code = ?)))";
        }
        $statement = self::$connection->prepare($sql . ' ORDER BY r.borrow_date DESC, r.id DESC');
        if ($query === '') {
            $statement->bind_param('iiii', $userId, $userId, $manage, $userId);
        } else {
            $statement->bind_param('iiiissssiiss', $userId, $userId, $manage, $userId,
                $pattern, $pattern, $pattern, $code, $codeSearch, $userId, $code, $code);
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

    public function create(int $userId, int $bookId, string $notes, bool $active = false): int
    {
        $this->validateNotes($notes);
        try {
            return $this->transaction(function () use ($userId, $bookId, $notes, $active) {
                $user = $this->execute('SELECT id FROM users WHERE id = ? AND active = 1 AND deleted_at IS NULL FOR UPDATE',
                    [$userId])->get_result()->fetch_assoc();
                if (!$user) {
                    throw new DomainException('Tài khoản không hoạt động.');
                }
                $stock = $this->execute('UPDATE books SET available_copies = available_copies - 1
                    WHERE id = ? AND deleted_at IS NULL AND available_copies > 0', [$bookId]);
                if ($stock->affected_rows !== 1) {
                    throw new DomainException('Sách không còn bản khả dụng.');
                }
                $status = $active ? 'ACTIVE' : 'PENDING';
                $code = sprintf('%05d', random_int(0, 99999));
                return $this->execute('INSERT INTO borrow_records
                    (user_id, book_id, borrow_date, due_date, status, notes, pickup_code, return_code)
                    VALUES (?, ?, CURRENT_DATE, IF(? = 1, CURRENT_DATE + INTERVAL 14 DAY, NULL), ?, ?, ?, ?)',
                    [$userId, $bookId, (int) $active, $status, $notes, $active ? null : $code, $active ? $code : null])->insert_id;
            });
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1062) {
                throw new DomainException('Người dùng đã có phiếu chưa lấy hoặc đang mượn sách này.');
            }
            throw $error;
        }
    }

    public function change(int $id, string $action, string $code = '', string $dueDate = '', string $notes = ''): void
    {
        $this->transaction(function () use ($id, $action, $code, $dueDate, $notes) {
            // Lock the book before the loan, matching the inventory update in create().
            $loan = $this->execute('SELECT book_id FROM borrow_records WHERE id = ?', [$id])->get_result()->fetch_assoc();
            if (!$loan) {
                throw new DomainException('Không tìm thấy phiếu mượn.');
            }
            $bookId = $loan['book_id'];
            $this->execute('SELECT id FROM books WHERE id = ? FOR UPDATE', [$bookId])->get_result()->fetch_assoc();
            $loan = $this->execute('SELECT *, DATEDIFF(CURRENT_DATE, due_date) AS days_late FROM borrow_records
                WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$id])->get_result()->fetch_assoc();
            if (!$loan) {
                throw new DomainException('Không tìm thấy phiếu mượn.');
            }
            $open = in_array($loan['status'], ['PENDING', 'ACTIVE'], true);

            switch ($action) {
                case 'pickup':
                    $this->verifyCode($loan, 'PENDING', 'pickup_code', $code);
                    $this->execute("UPDATE borrow_records SET status = 'ACTIVE', pickup_code = NULL, return_code = ?,
                        borrow_date = CURRENT_DATE, due_date = CURRENT_DATE + INTERVAL 14 DAY WHERE id = ?",
                        [sprintf('%05d', random_int(0, 99999)), $id]);
                    break;
                case 'return':
                    $this->verifyCode($loan, 'ACTIVE', 'return_code', $code);
                    $daysLate = max(0, (int) $loan['days_late']);
                    $this->execute('UPDATE borrow_records SET status = ?, return_code = NULL, return_date = CURRENT_DATE,
                        fine_amount = ?, fine_paid = 0 WHERE id = ?',
                        [$daysLate ? 'RETURNED_LATE' : 'RETURNED', $daysLate * 2000, $id]);
                    $this->releaseCopy($bookId);
                    break;
                case 'delete':
                    $this->execute('UPDATE borrow_records SET deleted_at = CURRENT_TIMESTAMP, pickup_code = NULL,
                        return_code = NULL WHERE id = ?', [$id]);
                    if ($open) {
                        $this->releaseCopy($bookId);
                    }
                    break;
                case 'pay':
                    if ($loan['status'] !== 'RETURNED_LATE' || $loan['fine_amount'] <= 0 || $loan['fine_paid']) {
                        throw new DomainException('Phiếu không có khoản phạt cần thu.');
                    }
                    $this->execute('UPDATE borrow_records SET fine_paid = 1 WHERE id = ?', [$id]);
                    break;
                case 'edit':
                    $this->validateNotes($notes);
                    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dueDate);
                    if ($loan['status'] !== 'ACTIVE' || !$date || $date->format('Y-m-d') !== $dueDate
                        || $dueDate < $loan['borrow_date']) {
                        throw new DomainException('Chỉ sửa phiếu đang mượn; hạn trả không được trước ngày mượn.');
                    }
                    $this->execute('UPDATE borrow_records SET due_date = ?, notes = ? WHERE id = ?', [$dueDate, $notes, $id]);
                    break;
                default:
                    throw new DomainException('Thao tác không hợp lệ.');
            }
        });
    }

    private function releaseCopy(int $bookId): void
    {
        $stock = $this->execute('UPDATE books SET available_copies = available_copies + 1
            WHERE id = ? AND available_copies < total_copies', [$bookId]);
        if ($stock->affected_rows !== 1) {
            throw new DomainException('Số lượng sách không nhất quán; chưa cập nhật phiếu.');
        }
    }

    private function verifyCode(array $loan, string $status, string $field, string $code): void
    {
        if ($loan['status'] !== $status || !preg_match('/^[0-9]{5}$/D', $code)
            || $loan[$field] === null || !hash_equals($loan[$field], $code)) {
            throw new DomainException('Mã xác nhận hoặc trạng thái phiếu không hợp lệ.');
        }
    }

    private function validateNotes(string $notes): void
    {
        if (!preg_match('/^.{0,2000}$/usD', $notes)) {
            throw new DomainException('Ghi chú tối đa 2.000 ký tự.');
        }
    }
}

<?php

require_once __DIR__ . '/Model.php';

class Reports extends Model
{
    public function inventory(): array
    {
        return $this->execute('SELECT COUNT(*) AS titles, COALESCE(SUM(total_copies), 0) AS total,
            COALESCE(SUM(available_copies), 0) AS available,
            (SELECT COUNT(*) FROM users WHERE deleted_at IS NULL) AS users,
            (SELECT COUNT(*) FROM digital_documents WHERE deleted_at IS NULL) AS documents
            FROM books WHERE deleted_at IS NULL')->get_result()->fetch_assoc();
    }

    public function loans(string $start, string $end): array
    {
        return $this->execute("SELECT
            COUNT(CASE WHEN return_date >= ? AND return_date < ? THEN 1 END) AS returned,
            COUNT(CASE WHEN status = 'ACTIVE' AND due_date < CURRENT_DATE THEN 1 END) AS overdue,
            COALESCE(SUM(CASE WHEN fine_paid = 1 THEN fine_amount END), 0) AS paid
            FROM borrow_records WHERE deleted_at IS NULL", [$start, $end])->get_result()->fetch_assoc();
    }

    public function weeks(string $start, string $end): array
    {
        $rows = $this->execute("SELECT FLOOR((DAY(borrow_date) - 1) / 7) + 1 AS week, COUNT(*) AS loans
            FROM borrow_records WHERE deleted_at IS NULL AND status <> 'PENDING' AND borrow_date >= ? AND borrow_date < ?
            GROUP BY week", [$start, $end])->get_result()->fetch_all(MYSQLI_ASSOC);
        return array_column($rows, 'loans', 'week');
    }

    public function topBooks(): array
    {
        return $this->execute("SELECT books.title, books.author, COUNT(*) AS loans
            FROM borrow_records JOIN books ON books.id = borrow_records.book_id
            WHERE borrow_records.deleted_at IS NULL AND books.deleted_at IS NULL AND status <> 'PENDING'
            GROUP BY books.id, books.title, books.author ORDER BY loans DESC, books.title, books.id LIMIT 10")
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

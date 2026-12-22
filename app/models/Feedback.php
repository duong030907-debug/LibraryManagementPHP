<?php

require_once __DIR__ . '/Model.php';

class Feedback extends Model
{
    protected $table = 'feedback';

    protected function allQuery(): string
    {
        return 'SELECT * FROM feedback WHERE deleted_at IS NULL ORDER BY created_at DESC, id DESC';
    }

    public function handle(int $id, string $handler): void
    {
        $saved = $this->execute('UPDATE feedback SET handled_by = ? WHERE id = ?
            AND deleted_at IS NULL AND handled_by IS NULL', [$handler, $id]);
        if (!$saved->affected_rows) {
            throw new DomainException('Phản hồi không tồn tại hoặc đã được xử lý.');
        }
    }
    public function send(string $title, string $content): void
    {
        if (!preg_match('/^.{1,150}$/usD', $title) || !preg_match('/^.{1,2000}$/usD', $content)) {
            throw new DomainException('Tiêu đề phải từ 1–150 ký tự và nội dung từ 1–2000 ký tự.');
        }
        // Intentionally no sender ID or name is collected in the row.
        $statement = self::$connection->prepare('INSERT INTO feedback (title, content) VALUES (?, ?)');
        $statement->bind_param('ss', $title, $content);
        $statement->execute();
    }
}

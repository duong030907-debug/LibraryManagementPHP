<?php

require_once __DIR__ . '/Model.php';

class Feedback extends Model
{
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

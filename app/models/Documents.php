<?php

require_once __DIR__ . '/Model.php';

class Documents extends Model
{
    public const TYPES = ['TEXTBOOK' => 'Giáo trình', 'THESIS' => 'Luận văn / Báo cáo', 'OTHER' => 'Tài liệu chung'];
    public const MAX_SIZE = 50 * 1024 * 1024;
    public const MIME_TYPES = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    public function search(string $query, string $type): array
    {
        $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $statement = self::$connection->prepare("SELECT id, title, author, description, document_type,
            file_name, file_size, content_type, download_count, uploaded_at
            FROM digital_documents WHERE deleted_at IS NULL
            AND (? = '' OR document_type = ?)
            AND (title LIKE ? ESCAPE '!' OR author LIKE ? ESCAPE '!' OR file_name LIKE ? ESCAPE '!' OR CAST(id AS CHAR) = ?)
            ORDER BY uploaded_at DESC, id DESC");
        $id = ltrim($query, '#');
        $statement->bind_param('ssssss', $type, $type, $pattern, $pattern, $pattern, $id);
        $statement->execute();
        return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id): ?array
    {
        return $this->execute('SELECT id, title, author, description, document_type, file_name FROM digital_documents
            WHERE id = ? AND deleted_at IS NULL', [$id])->get_result()->fetch_assoc() ?: null;
    }

    public function upload(int $userId, string $title, string $author, string $description, string $type, array $file,
        ?int $id = null): void
    {
        if (!preg_match('/^.{1,255}$/usD', $title) || !preg_match('/^.{0,255}$/usD', $author)
            || !preg_match('/^.{0,5000}$/usD', $description) || !isset(self::TYPES[$type])) {
            throw new DomainException('Thông tin tài liệu không hợp lệ.');
        }
        if ($id !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $this->execute('UPDATE digital_documents SET title = ?, author = ?, description = ?, document_type = ?
                WHERE id = ? AND deleted_at IS NULL', [$title, $author, $description, $type, $id]);
            return;
        }
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
            throw new DomainException('Không nhận được tệp hợp lệ hoặc tệp vượt quá giới hạn máy chủ.');
        }
        $path = $file['tmp_name'];
        $size = filesize($path);
        if (!$size || $size > self::MAX_SIZE) {
            throw new DomainException('Tệp phải có dung lượng từ 1 byte đến 50 MB.');
        }
        $name = basename(str_replace('\\', '/', (string) $file['name']));
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!preg_match('/^[^\x00-\x1F\x7F]{1,255}$/uD', $name) || !isset(self::MIME_TYPES[$extension])) {
            throw new DomainException('Chỉ hỗ trợ tệp PDF, DOC và DOCX.');
        }
        $detected = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $valid = $detected === self::MIME_TYPES[$extension];
        if ($extension === 'docx' && in_array($detected, [self::MIME_TYPES['docx'], 'application/zip'], true)) {
            if (!class_exists(ZipArchive::class)) {
                throw new DomainException('Máy chủ cần bật PHP zip để kiểm tra tệp DOCX.');
            }
            $zip = new ZipArchive();
            $valid = false;
            if ($zip->open($path, ZipArchive::RDONLY) === true) {
                $valid = $zip->locateName('[Content_Types].xml') !== false
                    && $zip->locateName('word/document.xml') !== false;
                $zip->close();
            }
        }
        if (!$valid) {
            throw new DomainException('Nội dung tệp không khớp định dạng đã chọn.');
        }

        $mime = self::MIME_TYPES[$extension];
        $statement = self::$connection->prepare($id === null
            ? 'INSERT INTO digital_documents (title, author, description, document_type, file_name, content_type, file_size, file_data, uploaded_by)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            : 'UPDATE digital_documents SET title = ?, author = ?, description = ?, document_type = ?,
               file_name = ?, content_type = ?, file_size = ?, file_data = ? WHERE id = ? AND deleted_at IS NULL');
        $target = $id ?? $userId;
        $blob = null;
        $statement->bind_param('ssssssibi', $title, $author, $description, $type, $name, $mime, $size, $blob, $target);
        $stream = fopen($path, 'rb');
        if ($stream === false) {
            throw new RuntimeException('Không thể đọc tệp.');
        }
        try {
            while (!feof($stream)) {
                $chunk = fread($stream, 65536);
                if ($chunk === false) {
                    throw new RuntimeException('Không thể đọc tệp.');
                }
                if ($chunk !== '') {
                    $statement->send_long_data(7, $chunk);
                }
            }
            $statement->execute();
        } finally {
            fclose($stream);
        }
    }

    public function download(int $id): ?array
    {
        $statement = self::$connection->prepare('SELECT file_name, content_type, file_data FROM digital_documents WHERE id = ? AND deleted_at IS NULL');
        $statement->bind_param('i', $id);
        $statement->execute();
        $document = $statement->get_result()->fetch_assoc();
        if (!$document) {
            return null;
        }
        $statement = self::$connection->prepare('UPDATE digital_documents SET download_count = download_count + 1 WHERE id = ? AND deleted_at IS NULL');
        $statement->bind_param('i', $id);
        $statement->execute();
        return $statement->affected_rows === 1 ? $document : null;
    }

    public function delete(int $id): bool
    {
        $statement = self::$connection->prepare('UPDATE digital_documents SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL');
        $statement->bind_param('i', $id);
        $statement->execute();
        return $statement->affected_rows === 1;
    }

    public function trash(): array
    {
        return $this->execute('SELECT id, title, author, file_name, deleted_at FROM digital_documents
            WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC, id DESC')->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function restore(int $id): bool
    {
        return $this->execute('UPDATE digital_documents SET deleted_at = NULL
            WHERE id = ? AND deleted_at IS NOT NULL', [$id])->affected_rows === 1;
    }
}

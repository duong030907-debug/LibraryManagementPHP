<?php

require_once __DIR__ . '/Model.php';

class Books extends Model
{
    private const SELECT_BOOKS = 'SELECT books.id, books.title, books.author, books.isbn,
        books.publisher, books.publish_year, books.cover_type, books.description, books.image_path,
        books.cover_image IS NOT NULL AS has_cover,
        books.available_copies AS available, books.total_copies AS total,
        categories.id AS category_id, categories.name AS category_name
        FROM books
        LEFT JOIN book_categories ON book_categories.book_id = books.id
        LEFT JOIN categories
            ON categories.id = book_categories.category_id AND categories.deleted_at IS NULL';

    public function all(): array
    {
        return $this->allBookWithCategories(parent::all());
    }

    protected function allQuery(): string
    {
        return self::SELECT_BOOKS . ' WHERE books.deleted_at IS NULL ORDER BY books.id, categories.name, categories.id';
    }

    public function search(string $query): array
    {
        if ($query === '') {
            return $this->all();
        }
        $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $rows = $this->execute(self::SELECT_BOOKS . " WHERE books.deleted_at IS NULL AND
            (books.title LIKE ? ESCAPE '!' OR books.author LIKE ? ESCAPE '!' OR books.isbn LIKE ? ESCAPE '!'
            OR CAST(books.id AS CHAR) = ?) ORDER BY books.id, categories.name, categories.id",
            [$pattern, $pattern, $pattern, ltrim($query, '#')])->get_result()->fetch_all(MYSQLI_ASSOC);
        return $this->allBookWithCategories($rows);
    }

    public function count(string $query = '', int $categoryId = 0, bool $availableOnly = false): int
    {
        [$where, $params] = $this->catalogFilters($query, $categoryId, $availableOnly);
        return (int) $this->execute('SELECT COUNT(*) AS total FROM books' . $where, $params)
            ->get_result()->fetch_assoc()['total'];
    }

    public function pagination(int $page, int $perPage, string $query = '', int $categoryId = 0,
        bool $availableOnly = false): array
    {
        $start = ($page - 1) * $perPage;
        [$where, $params] = $this->catalogFilters($query, $categoryId, $availableOnly);
        $rows = $this->execute(self::SELECT_BOOKS . ' JOIN (
            SELECT books.id FROM books' . $where . ' ORDER BY books.id LIMIT ?, ?
            ) AS page_books ON page_books.id = books.id ORDER BY books.id, categories.name, categories.id',
            [...$params, $start, $perPage])
            ->get_result()->fetch_all(MYSQLI_ASSOC);
        return $this->allBookWithCategories($rows);
    }

    private function catalogFilters(string $query, int $categoryId, bool $availableOnly): array
    {
        $where = ' WHERE books.deleted_at IS NULL';
        $params = [];
        if ($query !== '') {
            $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $where .= " AND (books.title LIKE ? ESCAPE '!' OR books.author LIKE ? ESCAPE '!'
                OR EXISTS (SELECT 1 FROM book_categories AS bc
                    JOIN categories AS c ON c.id = bc.category_id AND c.deleted_at IS NULL
                    WHERE bc.book_id = books.id AND c.name LIKE ? ESCAPE '!'))";
            $params = [$pattern, $pattern, $pattern];
        }
        if ($categoryId > 0) {
            $where .= ' AND EXISTS (SELECT 1 FROM book_categories AS bc
                JOIN categories AS c ON c.id = bc.category_id AND c.deleted_at IS NULL
                WHERE bc.book_id = books.id AND c.id = ?)';
            $params[] = $categoryId;
        }
        if ($availableOnly) {
            $where .= ' AND books.available_copies > 0';
        }
        return [$where, $params];
    }

    public function find($id): ?array
    {
        $statement = self::$connection->prepare(
            self::SELECT_BOOKS . ' WHERE books.deleted_at IS NULL AND books.id = ? ORDER BY categories.name, categories.id'
        );
        $statement->bind_param('i', $id);
        $statement->execute();

        $rows = $statement->get_result()->fetch_all(MYSQLI_ASSOC);

        return $this->allBookWithCategories($rows)[0] ?? null;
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
        array $categoryIds,
        ?int $total = null,
        ?array $cover = null
    ): void {
        $this->save($id, $isbn, $title, $author, $publisher, $publishYear, $description, $imagePath,
            $categoryIds, $total, $cover);
    }

    public function save(?int $id, string $isbn, string $title, string $author, ?string $publisher,
        ?int $publishYear, ?string $description, ?string $imagePath, array $categoryIds, ?int $total,
        ?array $cover): void
    {
        $isbn = str_replace([' ', '-'], '', $isbn);
        if (!preg_match('/^[0-9]{13}$/D', $isbn) || !preg_match('/^.{1,255}$/usD', $title)
            || !preg_match('/^.{1,255}$/usD', $author) || !preg_match('/^.{0,255}$/usD', $publisher ?? '')
            || strlen($description ?? '') > 65000 || ($total !== null && ($total < 1 || $total > 4294967295))
            || ($publishYear !== null && ($publishYear < 1 || $publishYear > 9999))) {
            throw new DomainException('Thông tin sách không hợp lệ.');
        }
        try {
            $this->transaction(function () use ($id, $isbn, $title, $author, $publisher, $publishYear, $description,
                $imagePath, $categoryIds, $total, $cover) {
                $values = [$isbn, $title, $author, $publisher, $publishYear, $description, $imagePath];
                if ($id === null) {
                    $total ??= 1;
                    $id = $this->execute('INSERT INTO books (isbn, title, author, publisher, publish_year, description,
                        image_path, total_copies, available_copies) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [...$values, $total, $total])->insert_id;
                } else {
                    $book = $this->execute('SELECT total_copies, available_copies, image_path FROM books
                        WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$id])->get_result()->fetch_assoc();
                    if (!$book) {
                        throw new OutOfBoundsException('Không tìm thấy sách.');
                    }
                    $unavailable = $book['total_copies'] - $book['available_copies'];
                    $total ??= $book['total_copies'];
                    if ($total < $unavailable) {
                        throw new DomainException('Số bản không được thấp hơn số bản đang mượn hoặc chờ lấy.');
                    }
                    $this->execute('UPDATE books SET isbn = ?, title = ?, author = ?, publisher = ?, publish_year = ?,
                        description = ?, image_path = ?, total_copies = ?, available_copies = ? WHERE id = ?',
                        [...$values, $total, $total - $unavailable, $id]);
                    $this->execute('DELETE FROM book_categories WHERE book_id = ?', [$id]);
                }
                foreach (array_unique($categoryIds, SORT_REGULAR) as $categoryId) {
                    $insert = $this->execute('INSERT INTO book_categories (book_id, category_id)
                        SELECT ?, id FROM categories WHERE id = ? AND deleted_at IS NULL', [$id, $categoryId]);
                    if ($insert->affected_rows !== 1) {
                        throw new DomainException('Thể loại không hợp lệ.');
                    }
                }
                if ($cover !== null) {
                    $this->execute('UPDATE books SET cover_type = ?, cover_image = ?, image_path = NULL WHERE id = ?', [...$cover, $id]);
                } elseif ($imagePath !== null && $imagePath !== ($book['image_path'] ?? null)) {
                    $this->execute('UPDATE books SET cover_type = IF(cover_image IS NULL, cover_type, NULL),
                        cover_image = NULL WHERE id = ?', [$id]);
                }
            });
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1062) {
                throw new DomainException('ISBN đã được sử dụng, kể cả trong thùng rác.');
            }
            throw $error;
        }
    }

    public function trash(): array
    {
        return $this->allBookWithCategories($this->execute(self::SELECT_BOOKS
            . ' WHERE books.deleted_at IS NOT NULL ORDER BY books.id, categories.name')->get_result()->fetch_all(MYSQLI_ASSOC));
    }

    public function remove(int $id): void
    {
        $this->transaction(function () use ($id) {
            $book = $this->execute('SELECT id FROM books WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$id]);
            if (!$book->get_result()->fetch_assoc()) {
                throw new DomainException('Không tìm thấy sách.');
            }
            if ($this->execute('SELECT id FROM borrow_records WHERE book_id = ? LIMIT 1', [$id])->get_result()->fetch_assoc()) {
                throw new DomainException('Không thể xóa sách đã có lịch sử mượn.');
            }
            $this->execute('UPDATE books SET deleted_at = CURRENT_TIMESTAMP WHERE id = ?', [$id]);
        });
    }

    public function restore(array $ids): void
    {
        $this->transaction(function () use ($ids) {
            foreach ($ids as $id) {
                $this->execute('UPDATE books SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL', [$id]);
            }
        });
    }

    public function purge(array $ids): void
    {
        $this->transaction(function () use ($ids) {
            foreach ($ids as $id) {
                $deleted = $this->execute('DELETE FROM books WHERE id = ? AND deleted_at IS NOT NULL
                    AND NOT EXISTS (SELECT 1 FROM borrow_records WHERE book_id = books.id)', [$id]);
                if ($deleted->affected_rows !== 1) {
                    throw new DomainException('Không thể xóa vĩnh viễn sách đã chọn.');
                }
            }
        });
    }

    public function cover(int $id): ?array
    {
        return $this->execute('SELECT cover_type, cover_image FROM books
            WHERE id = ? AND deleted_at IS NULL AND cover_image IS NOT NULL', [$id])->get_result()->fetch_assoc() ?: null;
    }

    private function allBookWithCategories(array $rows): array
    {
        $books = [];
        foreach ($rows as $row) {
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

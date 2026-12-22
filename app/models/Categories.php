<?php

require_once __DIR__ . '/Model.php';

class Categories extends Model
{
    public function all(): array
    {
        return self::$connection->query('SELECT id, name FROM categories WHERE deleted_at IS NULL ORDER BY name')
            ->fetch_all(MYSQLI_ASSOC);
    }
}

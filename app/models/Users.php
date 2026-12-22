<?php

require_once __DIR__ . '/Model.php';

class Users extends Model
{
    public const ROLES = ['STUDENT' => 'Thành viên', 'LIBRARIAN' => 'Thủ thư', 'ADMIN' => 'Quản trị viên'];
    private const SELECT_USERS = 'SELECT users.id, username, full_name, email, active, roles.name AS role
        FROM users JOIN roles ON roles.id = users.role_id WHERE users.deleted_at IS NULL AND roles.deleted_at IS NULL';
    private const SELECT_ACTIVE = 'SELECT users.id, users.username, users.full_name,
        users.email, users.created_at, roles.name AS role, users.password_hash
        FROM users JOIN roles ON roles.id = users.role_id
        WHERE users.active = 1 AND users.deleted_at IS NULL AND roles.deleted_at IS NULL';

    public function authenticate(string $username, string $password): ?array
    {
        $username = trim($username);
        if ($username === '' || $password === '' || strlen($password) > 72 || strpos($password, "\0") !== false) {
            return null;
        }
        $statement = self::$connection->prepare(self::SELECT_ACTIVE . ' AND users.username = ?');
        $statement->bind_param('s', $username);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        unset($user['password_hash']);
        return $user;
    }

    public function findActive(int $id): ?array
    {
        $statement = self::$connection->prepare(self::SELECT_ACTIVE . ' AND users.id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        if (!$user) {
            return null;
        }
        unset($user['password_hash']);
        return $user;
    }

    public function register(string $username, string $password, string $fullName, string $email): void
    {
        $this->save(null, $username, $password, $fullName, $email, 'STUDENT');
    }

    public function search(string $query): array
    {
        $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        return $this->execute(self::SELECT_USERS . " AND (username LIKE ? ESCAPE '!' OR full_name LIKE ? ESCAPE '!'
            OR email LIKE ? ESCAPE '!' OR CAST(users.id AS CHAR) = ?) ORDER BY full_name, users.id",
            [$pattern, $pattern, $pattern, ltrim($query, '#')])->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id): ?array
    {
        return $this->execute(self::SELECT_USERS . ' AND users.id = ?', [$id])->get_result()->fetch_assoc() ?: null;
    }

    public function save(?int $id, string $username, string $password, string $fullName, string $email,
        string $role, ?int $actorId = null): void
    {
        $username = trim($username);
        $fullName = trim($fullName);
        $email = trim($email);
        if ($id === null && !preg_match('/^.{3,50}$/usD', $username)) {
            throw new DomainException('Tên đăng nhập phải từ 3 đến 50 ký tự');
        }
        if (($id === null || $password !== '') && (!preg_match('/^.{6,}$/usD', $password)
            || strlen($password) > 72 || strpos($password, "\0") !== false)) {
            throw new DomainException('Mật khẩu phải có ít nhất 6 ký tự và tối đa 72 byte');
        }
        if (!preg_match('/^.{1,255}$/usD', $fullName)) {
            throw new DomainException('Họ tên không được để trống và tối đa 255 ký tự');
        }
        if ($email !== '' && (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            throw new DomainException('Email không hợp lệ');
        }

        if (!isset(self::ROLES[$role]) || ($id !== null && $id === $actorId && $role !== 'ADMIN')) {
            throw new DomainException('Vai trò không hợp lệ hoặc bạn đang thay đổi quyền của chính mình.');
        }
        $email = $email === '' ? null : $email;
        $hash = $password === '' ? null : password_hash($password, PASSWORD_BCRYPT);
        try {
            if ($id === null) {
                $statement = $this->execute('INSERT INTO users (role_id, username, password_hash, full_name, email)
                    SELECT id, ?, ?, ?, ? FROM roles WHERE name = ? AND deleted_at IS NULL',
                    [$username, $hash, $fullName, $email, $role]);
                if ($statement->affected_rows !== 1) {
                    throw new DomainException('Vai trò không còn khả dụng.');
                }
            } else {
                $this->execute('UPDATE users JOIN roles ON roles.name = ? AND roles.deleted_at IS NULL
                    SET users.role_id = roles.id, full_name = ?, email = ?, password_hash = COALESCE(?, password_hash)
                    WHERE users.id = ? AND users.deleted_at IS NULL', [$role, $fullName, $email, $hash, $id]);
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                throw new DomainException('Tên đăng nhập hoặc email đã được sử dụng');
            }
            throw $e;
        }
    }

    public function change(int $id, string $action, int $actorId): void
    {
        if ($id === $actorId) {
            throw new DomainException('Không thể khóa hoặc thay đổi vai trò của chính mình.');
        }
        if (in_array($action, ['lock', 'unlock'], true)) {
            $this->execute('UPDATE users SET active = ? WHERE id = ? AND deleted_at IS NULL', [(int) ($action === 'unlock'), $id]);
            return;
        }
        $roles = ['promote' => ['STUDENT', 'LIBRARIAN'], 'demote' => ['LIBRARIAN', 'STUDENT']];
        if (!isset($roles[$action])) {
            throw new DomainException('Thao tác không hợp lệ.');
        }
        [$old, $new] = $roles[$action];
        $changed = $this->execute('UPDATE users JOIN roles old_role ON old_role.id = users.role_id
            JOIN roles new_role ON new_role.name = ? AND new_role.deleted_at IS NULL
            SET users.role_id = new_role.id WHERE users.id = ? AND old_role.name = ? AND users.deleted_at IS NULL',
            [$new, $id, $old]);
        if (!$changed->affected_rows) {
            throw new DomainException('Vai trò hiện tại không phù hợp với thao tác.');
        }
    }
}


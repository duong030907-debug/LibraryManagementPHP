<?php

require_once __DIR__ . '/Model.php';

class Users extends Model
{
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
        $username = trim($username);
        $fullName = trim($fullName);
        $email = trim($email);
        if (!preg_match('/^.{3,50}$/usD', $username)) {
            throw new DomainException('Tên đăng nhập phải từ 3 đến 50 ký tự');
        }
        if (!preg_match('/^.{6,}$/usD', $password) || strlen($password) > 72 || strpos($password, "\0") !== false) {
            throw new DomainException('Mật khẩu phải có ít nhất 6 ký tự và tối đa 72 byte');
        }
        if (!preg_match('/^.{1,255}$/usD', $fullName)) {
            throw new DomainException('Họ tên không được để trống và tối đa 255 ký tự');
        }
        if ($email !== '' && (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            throw new DomainException('Email không hợp lệ');
        }

        $email = $email === '' ? null : $email;
        if ($email !== null) {
            $statement = self::$connection->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $statement->bind_param('s', $email);
            $statement->execute();
            if ($statement->get_result()->fetch_assoc()) {
                throw new DomainException('Email đã được sử dụng');
            }
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        try {
            $statement = self::$connection->prepare(
                "INSERT INTO users (role_id, username, password_hash, full_name, email)
                 SELECT id, ?, ?, ?, ? FROM roles WHERE name = 'STUDENT' AND deleted_at IS NULL"
            );
            $statement->bind_param('ssss', $username, $hash, $fullName, $email);
            $statement->execute();
            if ($statement->affected_rows !== 1) {
                throw new RuntimeException('Không tìm thấy vai trò STUDENT');
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                throw new DomainException('Tên đăng nhập hoặc email đã được sử dụng');
            }
            throw $e;
        }
    }
}


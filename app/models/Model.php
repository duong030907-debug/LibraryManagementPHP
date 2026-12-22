<?php

require_once __DIR__ . '/../../config/database.php';


class Model{
    protected $table;
    protected static $connection;
    public function __construct(){
        if(!self::$connection) {
            self::$connection= new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
            self::$connection->set_charset(DB_CHARSET);
        }
        // return self::$connection;
    }

    public function all()
    {

    $sql = self::$connection->prepare($this->allQuery());

    $sql->execute();

    return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    protected function execute(string $query, array $parameters = []): mysqli_stmt
    {
        $statement = self::$connection->prepare($query);
        $statement->execute($parameters);
        return $statement;
    }

    protected function transaction(callable $work)
    {
        self::$connection->begin_transaction();
        try {
            $result = $work();
            self::$connection->commit();
            return $result;
        } catch (Throwable $error) {
            self::$connection->rollback();
            throw $error;
        }
    }

    protected function allQuery(): string
    {
        return "SELECT * FROM `{$this->table}`";
    }

    public function find($id)
    {
    $sql = self::$connection->prepare(
        "SELECT * FROM `{$this->table}` WHERE id = ?"
    );
    $sql->bind_param("s", $id);
    $sql->execute();

    return $sql->get_result()->fetch_assoc(); 
}
}

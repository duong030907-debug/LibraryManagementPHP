<?php

require_once __DIR__ . '/../../config/database.php';

abstract class Model
{
    protected static mysqli $connection;

    public function __construct()
    {
        if (!isset(self::$connection)) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $connection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
            $connection->set_charset(DB_CHARSET);
            self::$connection = $connection;
        }
    }
}

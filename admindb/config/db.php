<?php
class Database {
    private static $host = 'localhost';
    private static $db_name = 'inmobiliaria_db';
    private static $username = 'root';
    private static $password = ''; // Por defecto vacío en XAMPP
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                self::$conn = new PDO($dsn, self::$username, self::$password, $options);
            } catch (PDOException $e) {
                die("Error crítico de conexión a BD: " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}
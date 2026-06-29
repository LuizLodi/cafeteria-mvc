<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $host = env('DB_HOST', 'localhost');
            $port = env('DB_PORT', '5432');
            $nome = env('DB_NAME');
            $user = env('DB_USER');
            $pass = env('DB_PASS');

            $dsn = "pgsql:host={$host};port={$port};dbname={$nome}";

            try {
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                die('Erro ao conectar no banco de dados: ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
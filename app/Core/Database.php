<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            try {
                $host = '127.0.0.1';   // ✅ PAS localhost
                $port = 3307;          // ✅ TON PORT
                $db   = 'Loyalty_Points_System';
                $user = 'root';
                $pass = '';

                $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("❌ Erreur de connexion DB : " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}

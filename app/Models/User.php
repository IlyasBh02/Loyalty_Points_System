<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        // ✅ Utilisation du singleton Database
        $this->db = Database::getConnection();
    }

    // Chercher un user par email
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    // Créer un nouvel utilisateur
    public function create(string $email, string $password, string $name)
    {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            INSERT INTO users (email, password_hash, name)
            VALUES (:email, :password_hash, :name)
        ");

        return $stmt->execute([
            'email' => $email,
            'password_hash' => $password_hash,
            'name' => $name
        ]);
    }

    // Chercher un user par ID
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }
}

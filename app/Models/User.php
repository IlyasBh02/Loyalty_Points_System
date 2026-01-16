<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function register($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT); // Sécurité !
        $sql = "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'hash' => $hash
        ]);
    }

    // public function findByEmail($email) {
    //     $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
    //     $stmt->execute(['email' => $email]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }

    public function findById($id) {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(\PDO::FETCH_ASSOC);
}

}
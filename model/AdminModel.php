<?php
class AdminModel {
    private $pdo;

    public function __construct($dbname) {
        $this->pdo = new PDO("mysql:host=localhost;dbname=$dbname;charset=utf8", "root", "root");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function checkLogin($username, $password) {
        // ⚠️ Ici on met "admin" au lieu de "admins"
        $stmt = $this->pdo->prepare("SELECT * FROM admin WHERE username = :username LIMIT 1");
        $stmt->execute([":username" => $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin["password"])) {
            return $admin;
        }
        return false;
    }
}

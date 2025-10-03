<?php
// Choix de l'environnement : "test" ou "production"
$env = "production"; // changer en "production" sur le serveur

$dbConfig = [
    "test" => [
        "host" => "127.0.0.1",
        "port" => 8889,         // port MySQL MAMP
        "dbname" => "test_db",
        "user" => "root",
        "pass" => "root"
    ],
    "production" => [
        "host" => "sql105.infinityfree.com",
        "port" => 3306,
        "dbname" => "if0_40071890_infinity_db",
        "user" => "USERNAME_ICI",
        "pass" => "PASSWORD_ICI"
    ]
];

try {
    $cfg = $dbConfig[$env];
    $conn = new PDO(
        "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset=utf8mb4",
        $cfg['user'],
        $cfg['pass']
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion DB : " . $e->getMessage());
}

<?php
class ParticipantModel {
    private $conn;

    public function __construct(PDO $pdo) {
        $this->conn = $pdo;
    }

public function addParticipant($nom, $prenom, $entreprise) {
    $stmt = $this->conn->prepare(
        "INSERT INTO participants (nom, prenom, entreprise, date_inscription) 
         VALUES (?, ?, ?, NOW())"
    );
    return $stmt->execute([$nom, $prenom, $entreprise]);
}

    public function getAllParticipants() {
        $stmt = $this->conn->query("SELECT * FROM participants ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

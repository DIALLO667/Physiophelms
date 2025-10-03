<?php
require_once __DIR__ . '/../model/ParticipantModel.php';

class ParticipantController {
    private $model;

    public function __construct($pdo) {
        $this->model = new ParticipantModel($pdo);
    }

    public function ajouterParticipant($nom, $prenom, $entreprise) {
        return $this->model->addParticipant($nom, $prenom, $entreprise);
    }

    public function listerParticipants() {
        return $this->model->getAllParticipants();
    }
}

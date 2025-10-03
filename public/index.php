<?php
// index.php (racine)

// Affichage des erreurs pour debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    // Connexion à la base de données
    require_once __DIR__ . '/config/db.php'; // correct pour racine

    // Inclusion du controller
    require_once __DIR__ . '/controller/ParticipantController.php';

    // Instanciation du controller
    $participantCtrl = new ParticipantController($conn);

    $error = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $entreprise = trim($_POST['entreprise'] ?? '');

        if ($nom === '' || $prenom === '') {
            $error = "Veuillez remplir le nom et le prénom.";
        } else {
            $participantCtrl->ajouterParticipant($nom, $prenom, $entreprise);
            // Redirection vers confirmation
            header("Location: confirmation.php");
            exit;
        }
    }

    // Inclusion de la vue
    $viewFile = __DIR__ . '/view/index_view.php';
    if (file_exists($viewFile)) {
        include $viewFile;
    } else {
        throw new Exception("Vue introuvable !");
    }

} catch (Exception $e) {
    die("Erreur PHP : " . $e->getMessage());
}

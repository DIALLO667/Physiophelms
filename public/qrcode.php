<?php
// Inclure la librairie
require_once "lib/phpqrcode/qrlib.php";

// Lien du formulaire participant
$link = "http://localhost:8888/evenement/public/index.php";

// Générer et afficher directement le QR code
header('Content-Type: image/png');
QRcode::png($link, false, QR_ECLEVEL_L, 8);

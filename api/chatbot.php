<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
$in = json_decode(file_get_contents('php://input'), true);
$msg = strtolower($in['message'] ?? '');
if (preg_match('/bonjour|hello|hi|salut/', $msg)) {
    $reply = 'Bonjour et bienvenue sur ELEVATE By IBN ! 😊 Je suis EVA, votre assistante virtuelle. Êtes-vous ici pour découvrir nos formations ?';
} elseif (preg_match('/sap/', $msg)) {
    $reply = 'Nous proposons des formations SAP dans les modules FI, MM, SD, ABAP, BI, BTP, SAC, HCM, SuccessFactors. Souhaitez-vous voir le catalogue ?';
} elseif (preg_match('/odoo/', $msg)) {
    $reply = 'Nous proposons des formations Odoo dans les modules comptabilité, ventes, achats, technique. Souhaitez-vous voir le catalogue ?';
} else {
    $reply = 'Je suis EVA, votre assistante ELEVATE. Puis-je vous aider avec SAP, Odoo ou les parcours ?';
}
echo json_encode(['reply' => $reply]);

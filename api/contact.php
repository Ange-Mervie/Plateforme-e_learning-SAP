<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = current_lang();
$isEn = $lang === 'en';
$msg = static fn (string $fr, string $en): string => $isEn ? $en : $fr;

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$isJson = stripos($contentType, 'application/json') !== false;
$payload = $_POST;
if ($isJson) {
    $decoded = json_decode((string) file_get_contents('php://input'), true);
    $payload = is_array($decoded) ? $decoded : [];
}

$respond = static function (int $status, array $body, bool $redirectOnFormError = true) use ($isJson): void {
    if ($isJson || !$redirectOnFormError) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    $url = $body['ok'] ?? false
        ? '/contact?sent=' . urlencode((string) ($body['reference'] ?? ''))
        : '/contact?error=1';
    redirect($url);
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    $respond(405, ['ok' => false, 'message' => $msg('Méthode non autorisée.', 'Method not allowed.')], false);
}

$token = (string) ($payload['csrf_token'] ?? '');
if (!verify_csrf($token)) {
    $respond(419, ['ok' => false, 'message' => $msg('Session expirée. Veuillez recharger la page.', 'Session expired. Please reload the page.')], false);
}

if (trim((string) ($payload['website'] ?? '')) !== '') {
    $respond(422, ['ok' => false, 'message' => $msg('Requête invalide.', 'Invalid request.')], false);
}

$field = static function (string $key) use ($payload): string {
    return trim((string) ($payload[$key] ?? ''));
};

$nom = $field('nom');
$email = $field('email');
$telephone = $field('telephone');
$ville = $field('ville');
$pays = $field('pays');
$situation = $field('situation');
$formation = $field('formation');
$module = $field('module');
$formateur = $field('formateur');
$niveau = $field('niveau');
$objectif = $field('objectif');
$mode = $field('mode');
$disponibilite = $field('disponibilite');
$dateDebut = $field('date_debut');
$dejaUtilise = $field('deja_utilise_sap');
$dejaFormation = $field('deja_formation_sap');
$attentes = $field('attentes');
$message = $field('message');
$consentement = isset($payload['consentement']) && (string) $payload['consentement'] !== '' ? 1 : 0;

$errors = [];
if ($nom === '' || mb_strlen($nom) < 2) {
    $errors['nom'] = $msg('Le nom est requis (2 caractères minimum).', 'Name is required (at least 2 characters).');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = $msg('Une adresse e-mail valide est requise.', 'A valid email address is required.');
}
if (strlen(preg_replace('/\D+/', '', $telephone) ?? '') < 8) {
    $errors['telephone'] = $msg('Un numéro de téléphone valide est requis.', 'A valid phone number is required.');
}
foreach (['situation', 'formation', 'niveau', 'objectif', 'mode', 'disponibilite', 'deja_utilise_sap', 'deja_formation_sap', 'attentes'] as $requiredField) {
    if ($field($requiredField) === '') {
        $errors[$requiredField] = $msg('Ce champ est requis.', 'This field is required.');
    }
}
if (!$consentement) {
    $errors['consentement'] = $msg('Le consentement est requis.', 'Consent is required.');
}
if ($dateDebut !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut)) {
    $dateDebut = '';
}

if ($errors) {
    $respond(422, ['ok' => false, 'message' => $msg('Veuillez vérifier les champs requis.', 'Please check the required fields.'), 'errors' => $errors]);
}

$formationSlug = $formation;
$course = elevate_course($formation);
$formationLabel = $course ? elevate_course_title($course, $lang) : ($formation === 'autre' ? $msg('Autre / à définir', 'Other / to define') : $formation);
if ($course && $module === '') {
    $module = (string) $course['module'];
}
if ($course && $formateur === '' && !empty($course['trainerSlug'])) {
    $formateur = (string) $course['trainerSlug'];
}

$reference = 'ELV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

try {
    $stmt = db()->prepare(
        'INSERT INTO demandes_contact
        (reference, nom, email, telephone, ville, pays, situation, formation, formation_slug, module, formateur, niveau, objectif, mode, disponibilite, date_debut, deja_utilise_sap, deja_formation_sap, attentes, message, consentement, statut, created_at)
        VALUES
        (:reference, :nom, :email, :telephone, :ville, :pays, :situation, :formation, :formation_slug, :module, :formateur, :niveau, :objectif, :mode, :disponibilite, :date_debut, :deja_utilise_sap, :deja_formation_sap, :attentes, :message, :consentement, :statut, NOW())'
    );
    $stmt->execute([
        'reference' => $reference,
        'nom' => $nom,
        'email' => $email,
        'telephone' => $telephone,
        'ville' => $ville !== '' ? $ville : null,
        'pays' => $pays !== '' ? $pays : null,
        'situation' => $situation,
        'formation' => $formationLabel,
        'formation_slug' => $formationSlug !== '' ? $formationSlug : null,
        'module' => $module !== '' ? $module : null,
        'formateur' => $formateur !== '' ? $formateur : null,
        'niveau' => $niveau,
        'objectif' => $objectif,
        'mode' => $mode,
        'disponibilite' => $disponibilite,
        'date_debut' => $dateDebut !== '' ? $dateDebut : null,
        'deja_utilise_sap' => $dejaUtilise,
        'deja_formation_sap' => $dejaFormation,
        'attentes' => $attentes,
        'message' => $message !== '' ? $message : null,
        'consentement' => $consentement,
        'statut' => 'nouvelle',
    ]);
} catch (Throwable $exception) {
    error_log('ELEVATE contact request failed: ' . $exception->getMessage());
    $respond(503, ['ok' => false, 'message' => $msg("L'enregistrement est momentanément indisponible. Veuillez réessayer plus tard.", 'The request could not be saved right now. Please try again later.')]);
}

$respond(201, [
    'ok' => true,
    'reference' => $reference,
    'message' => $msg('Votre demande a bien été enregistrée.', 'Your request has been recorded.'),
]);

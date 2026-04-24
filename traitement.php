<?php
// TRAITEMENT.PHP — Insertion en base de données
require_once 'connexion.php';

// Vérification méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Récupération et nettoyage des données
$nom       = trim($_POST['nom']       ?? '');
$prenom    = trim($_POST['prenom']    ?? '');
$filiereId = intval($_POST['filiere_id'] ?? 0);

// Validation serveur (sécurité supplémentaire)
$errors = [];
if (empty($nom))       $errors[] = 'Le nom est requis.';
if (empty($prenom))    $errors[] = 'Le prénom est requis.';
if ($filiereId <= 0)   $errors[] = 'Veuillez choisir une filière valide.';

if (!empty($errors)) {
    // En cas d'erreur, rediriger avec message
    header('Location: index.php?error=validation');
    exit;
}

// Vérifier que la filière existe bien (sécurité)
$checkFiliere = $pdo->prepare("SELECT id FROM filieres WHERE id = ?");
$checkFiliere->execute([$filiereId]);
if (!$checkFiliere->fetch()) {
    header('Location: index.php?error=filiere');
    exit;
}

// Insertion sécurisée (requête préparée)
try {
    $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $prenom, $filiereId]);
    header('Location: index.php?success=add');
    exit;
} catch (PDOException $e) {
    header('Location: index.php?error=db');
    exit;
}

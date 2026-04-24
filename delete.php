<?php
// DELETE.PHP — Suppression d'un étudiant
require_once 'connexion.php';

// Récupérer l'ID depuis l'URL
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=invalid');
    exit;
}

// Vérifier que l'étudiant existe
$stmt = $pdo->prepare("SELECT id FROM etudiants WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: index.php?error=notfound');
    exit;
}

// Suppression sécurisée
try {
    $delete = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
    $delete->execute([$id]);
    header('Location: index.php?success=delete');
    exit;
} catch (PDOException $e) {
    header('Location: index.php?error=db');
    exit;
}

<?php
// UPDATE.PHP — Modification d'un étudiant
require_once 'connexion.php';

// Récupérer l'ID depuis l'URL
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?error=invalid');
    exit;
}

// Récupérer les données de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: index.php?error=notfound');
    exit;
}

// Traitement du formulaire de modification (POST)
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom']       ?? '');
    $prenom    = trim($_POST['prenom']    ?? '');
    $filiereId = intval($_POST['filiere_id'] ?? 0);

    if (empty($nom))     $errors[] = 'Le nom est requis.';
    if (empty($prenom))  $errors[] = 'Le prénom est requis.';
    if ($filiereId <= 0) $errors[] = 'Veuillez choisir une filière valide.';

    if (empty($errors)) {
        try {
            $update = $pdo->prepare("UPDATE etudiants SET nom = ?, prenom = ?, filiere_id = ? WHERE id = ?");
            $update->execute([$nom, $prenom, $filiereId, $id]);
            header('Location: index.php?success=update');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Erreur lors de la mise à jour.';
        }
    }

    // Mettre à jour les valeurs pour réaffichage
    $etudiant['nom']       = $nom;
    $etudiant['prenom']    = $prenom;
    $etudiant['filiere_id'] = $filiereId;
}

// Récupérer toutes les filières
$stmtFilieres = $pdo->query("SELECT * FROM filieres ORDER BY nom");
$filieres = $stmtFilieres->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier l'étudiant — Gestion Étudiants</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- HEADER -->
<header>
  <div class="header-inner">
    <a href="index.php" class="logo">
      <div class="logo-icon">🎓</div>
      <span class="logo-text">Génie<span>Étudiant</span></span>
    </a>
    <nav>
      <a href="index.php">🏠 Accueil</a>
    </nav>
  </div>
</header>

<main>

  <!-- PAGE HEADER -->
  <div class="page-header">
    <h1>Modifier un <span>étudiant</span></h1>
    <p>Mettez à jour les informations de l'étudiant sélectionné.</p>
  </div>

  <!-- ERREURS SERVEUR -->
  <?php if (!empty($errors)): ?>
  <div class="alert alert-error" data-autohide>
    ❌ <?= htmlspecialchars(implode(' | ', $errors)) ?>
  </div>
  <?php endif; ?>

  <!-- FORMULAIRE DE MODIFICATION -->
  <div class="card">
    <form id="form-etudiant" method="POST" action="update.php?id=<?= $id ?>" novalidate>
      <div class="form-grid">

        <div class="form-group">
          <label for="nom">Nom</label>
          <input
            type="text"
            id="nom"
            name="nom"
            placeholder="Ex : Diallo"
            value="<?= htmlspecialchars($etudiant['nom']) ?>"
            autocomplete="off">
          <span class="error-msg" id="nom-error"></span>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input
            type="text"
            id="prenom"
            name="prenom"
            placeholder="Ex : Mamadou"
            value="<?= htmlspecialchars($etudiant['prenom']) ?>"
            autocomplete="off">
          <span class="error-msg" id="prenom-error"></span>
        </div>

        <div class="form-group full">
          <label for="filiere_id">Filière</label>
          <div class="select-wrapper">
            <select id="filiere_id" name="filiere_id">
              <option value="">— Choisir une filière —</option>
              <?php foreach ($filieres as $f): ?>
              <option
                value="<?= $f['id'] ?>"
                <?= ($f['id'] == $etudiant['filiere_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($f['nom']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
        <a href="index.php" class="btn btn-secondary">✕ Annuler</a>
      </div>
    </form>
  </div>

</main>

<footer>
  <p>GénieÉtudiant &copy; <?= date('Y') ?> — Application de gestion des étudiants</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>

<?php
require_once 'connexion.php';

// Récupérer le message flash
$flash = '';
$flashType = '';
if (isset($_GET['success'])) {
    $flashType = 'success';
    switch ($_GET['success']) {
        case 'add':    $flash = '✅ Étudiant ajouté avec succès.'; break;
        case 'update': $flash = '✅ Étudiant modifié avec succès.'; break;
        case 'delete': $flash = '✅ Étudiant supprimé avec succès.'; break;
    }
}
if (isset($_GET['error'])) {
    $flashType = 'error';
    $flash = '❌ Une erreur s\'est produite. Veuillez réessayer.';
}

// Récupérer toutes les filières (pour le formulaire)
$stmtFilieres = $pdo->query("SELECT * FROM filieres ORDER BY nom");
$filieres = $stmtFilieres->fetchAll();

// Récupérer tous les étudiants (avec jointure filière)
$stmtEtudiants = $pdo->query("
    SELECT e.id, e.nom, e.prenom, f.nom AS filiere
    FROM etudiants e
    INNER JOIN filieres f ON e.filiere_id = f.id
    ORDER BY e.nom, e.prenom
");
$etudiants = $stmtEtudiants->fetchAll();

// Stats
$totalEtudiants = count($etudiants);
$totalFilieres  = count($filieres);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion Étudiants</title>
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
      <a href="index.php" class="active">🏠 Accueil</a>
    </nav>
  </div>
</header>

<main>

  <!-- PAGE HEADER -->
  <div class="page-header">
    <h1>Tableau de <span>bord</span></h1>
    <p>Gérez vos étudiants et leurs filières en toute simplicité.</p>
  </div>

  <!-- FLASH MESSAGE -->
  <?php if ($flash): ?>
  <div class="alert alert-<?= $flashType ?>" data-autohide>
    <?= htmlspecialchars($flash) ?>
  </div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-icon">👨‍🎓</div>
      <div class="stat-label">Total Étudiants</div>
      <div class="stat-value"><?= $totalEtudiants ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📚</div>
      <div class="stat-label">Filières</div>
      <div class="stat-value"><?= $totalFilieres ?></div>
    </div>
  </div>

  <!-- FORMULAIRE D'AJOUT -->
  <h2 class="section-title">➕ Ajouter un étudiant</h2>
  <div class="card" style="margin-bottom: 2.5rem;">
    <form id="form-etudiant" method="POST" action="traitement.php" novalidate>
      <div class="form-grid">

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" placeholder="Ex : Diallo" autocomplete="off">
          <span class="error-msg" id="nom-error"></span>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom" placeholder="Ex : Mamadou" autocomplete="off">
          <span class="error-msg" id="prenom-error"></span>
        </div>

        <div class="form-group full">
          <label for="filiere_id">Filière</label>
          <div class="select-wrapper">
            <select id="filiere_id" name="filiere_id">
              <option value="">— Choisir une filière —</option>
              <?php foreach ($filieres as $f): ?>
              <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">➕ Ajouter l'étudiant</button>
        <button type="reset" class="btn btn-secondary">↺ Réinitialiser</button>
      </div>
    </form>
  </div>

  <!-- LISTE DES ÉTUDIANTS -->
  <h2 class="section-title">📋 Liste des étudiants</h2>

  <?php if (empty($etudiants)): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-icon">🎓</div>
      <p>Aucun étudiant enregistré. Utilisez le formulaire ci-dessus pour en ajouter.</p>
    </div>
  </div>
  <?php else: ?>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Filière</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($etudiants as $i => $etudiant): ?>
        <tr>
          <td style="color:var(--text-muted); font-size:0.8rem;"><?= $i + 1 ?></td>
          <td><strong><?= htmlspecialchars($etudiant['nom']) ?></strong></td>
          <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
          <td><span class="badge"><?= htmlspecialchars($etudiant['filiere']) ?></span></td>
          <td>
            <div class="actions-cell">
              <a href="update.php?id=<?= $etudiant['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
              <button
                class="btn btn-danger"
                onclick="confirmDelete('<?= addslashes(htmlspecialchars($etudiant['nom'])) ?>','<?= addslashes(htmlspecialchars($etudiant['prenom'])) ?>','delete.php?id=<?= $etudiant['id'] ?>')">
                🗑️ Supprimer
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

</main>

<footer>
  <p>GénieÉtudiant &copy; <?= date('Y') ?> — Application de gestion des étudiants</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>

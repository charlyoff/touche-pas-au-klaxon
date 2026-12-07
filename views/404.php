<?php
$utilisateur = $_SESSION['utilisateur'] ?? null;
$csrf = $_SESSION['csrf'] ?? '';
$titre = 'Page introuvable';
require __DIR__ . '/layout/header.php';
?>

<h1 class="titre-page">Page introuvable</h1>
<p>La page que vous avez demandée n'existe pas.</p>
<a href="/" class="btn btn-primary">Retour à l'accueil</a>

<?php require __DIR__ . '/layout/footer.php'; ?>

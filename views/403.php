<?php
$utilisateur = $_SESSION['utilisateur'] ?? null;
$csrf = $_SESSION['csrf'] ?? '';
$titre = 'Accès refusé';
require __DIR__ . '/layout/header.php';
?>

<h1 class="titre-page">Accès refusé</h1>
<p>Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
<a href="/" class="btn btn-primary">Retour à l'accueil</a>

<?php require __DIR__ . '/layout/footer.php'; ?>

<?php $titre = 'Modifier un trajet'; require __DIR__ . '/../layout/header.php'; ?>

<h1 class="titre-page">Modifier le trajet</h1>

<?php $action = '/trajet/' . (int) $trajet['id_trajet'] . '/modifier'; require __DIR__ . '/_formulaire.php'; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>

<?php $titre = 'Tableau de bord'; require __DIR__ . '/../layout/header.php'; ?>

<h1 class="titre-page">Tableau de bord</h1>

<div class="row g-3">
    <?php foreach ([
        ['/admin/utilisateurs', $nbUsers,   'Utilisateurs'],
        ['/admin/agences',      $nbAgences, 'Agences'],
        ['/admin/trajets',      $nbTrajets, 'Trajets'],
    ] as [$lien, $nombre, $libelle]): ?>
        <div class="col-md-4">
            <a href="<?= $lien ?>" class="carte-admin">
                <span class="chiffre"><?= (int) $nombre ?></span>
                <span><?= $libelle ?></span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

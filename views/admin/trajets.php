<?php $titre = 'Trajets'; require __DIR__ . '/../layout/header.php'; ?>

<h1 class="titre-page">Tous les trajets</h1>

<div class="table-responsive">
<table class="table tableau-trajets align-middle">
    <thead>
        <tr><th scope="col">Départ</th><th scope="col">Date</th>
            <th scope="col">Destination</th><th scope="col">Date</th>
            <th scope="col">Places</th><th scope="col">Proposé par</th>
            <th scope="col" class="text-end">Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($trajets as $t): ?>
        <?php $passe = strtotime($t['gdh_depart']) < time(); ?>
        <tr<?= $passe ? ' class="trajet-passe"' : '' ?>>
            <td><?= htmlspecialchars($t['agence_depart']) ?></td>
            <td><?= date('d/m/y H:i', strtotime($t['gdh_depart'])) ?></td>
            <td><?= htmlspecialchars($t['agence_arrivee']) ?></td>
            <td><?= date('d/m/y H:i', strtotime($t['gdh_arrivee'])) ?></td>
            <td><?= (int) $t['places_disponibles'] ?> / <?= (int) $t['places_total'] ?></td>
            <td><?= htmlspecialchars($t['prenom_auteur'] . ' ' . $t['nom_auteur']) ?></td>
            <td class="text-end actions">
                <form method="post" action="/admin/trajets/<?= (int) $t['id_trajet'] ?>/supprimer"
                      class="d-inline" onsubmit="return confirm('Supprimer ce trajet ?');">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <button type="submit" class="lien-icone lien-icone--danger">
                        <i class="bi bi-trash" aria-hidden="true"></i>
                        <span class="visually-hidden">Supprimer le trajet</span>
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

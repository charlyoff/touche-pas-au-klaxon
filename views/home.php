<?php
/** @var array<string,mixed>|null $utilisateur */
/** @var list<array<string,mixed>> $trajets */
$titre = 'Trajets proposés';
require __DIR__ . '/layout/header.php';
?>

<h1 class="titre-page">
    <?= empty($utilisateur)
        ? "Pour obtenir plus d'informations sur un trajet, veuillez vous connecter"
        : 'Trajets proposés' ?>
</h1>

<?php if ($trajets === []): ?>
    <p>Aucun trajet n'est proposé pour le moment.</p>
<?php else: ?>
<div class="table-responsive">
<table class="table tableau-trajets align-middle">
    <thead>
        <tr>
            <th scope="col">Départ</th><th scope="col">Date</th><th scope="col">Heure</th>
            <th scope="col">Destination</th><th scope="col">Date</th><th scope="col">Heure</th>
            <th scope="col">Places</th>
            <?php if (!empty($utilisateur)): ?><th scope="col"><span class="visually-hidden">Actions</span></th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($trajets as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['agence_depart']) ?></td>
            <td><?= date('d/m/y', strtotime($t['gdh_depart'])) ?></td>
            <td><?= date('H:i', strtotime($t['gdh_depart'])) ?></td>
            <td><?= htmlspecialchars($t['agence_arrivee']) ?></td>
            <td><?= date('d/m/y', strtotime($t['gdh_arrivee'])) ?></td>
            <td><?= date('H:i', strtotime($t['gdh_arrivee'])) ?></td>
            <td><?= (int) $t['places_disponibles'] ?></td>

            <?php if (!empty($utilisateur)): ?>
            <td class="actions text-nowrap">
                <button type="button" class="lien-icone" data-bs-toggle="modal"
                        data-bs-target="#detail<?= (int) $t['id_trajet'] ?>">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                    <span class="visually-hidden">Détails du trajet</span>
                </button>

                <?php if ((int) $t['id_utilisateur'] === $utilisateur['id']): ?>
                    <a href="/trajet/<?= (int) $t['id_trajet'] ?>/modifier" class="lien-icone">
                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                        <span class="visually-hidden">Modifier le trajet</span>
                    </a>

                    <form method="post" action="/trajet/<?= (int) $t['id_trajet'] ?>/supprimer"
                          class="d-inline" onsubmit="return confirm('Supprimer ce trajet ?');">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                        <button type="submit" class="lien-icone lien-icone--danger">
                            <i class="bi bi-trash" aria-hidden="true"></i>
                            <span class="visually-hidden">Supprimer le trajet</span>
                        </button>
                    </form>
                <?php endif; ?>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<?php if (!empty($utilisateur)): ?>
    <?php foreach ($trajets as $t): ?>
    <div class="modal fade" id="detail<?= (int) $t['id_trajet'] ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title h5">Détails du trajet</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <p class="mb-2"><strong>Proposé par :</strong> <?= htmlspecialchars($t['prenom_auteur'] . ' ' . $t['nom_auteur']) ?></p>
            <p class="mb-2"><strong>Téléphone :</strong> <?= htmlspecialchars($t['telephone']) ?></p>
            <p class="mb-2"><strong>Email :</strong> <?= htmlspecialchars($t['email']) ?></p>
            <p class="mb-0"><strong>Places au total :</strong> <?= (int) $t['places_total'] ?></p>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>

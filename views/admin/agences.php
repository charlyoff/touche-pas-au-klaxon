<?php $titre = 'Agences'; require __DIR__ . '/../layout/header.php'; ?>

<h1 class="titre-page">Agences</h1>

<form method="post" action="/admin/agences/creer" class="d-flex gap-2 mb-4" style="max-width: 560px;">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <label for="nouvelle_agence" class="visually-hidden">Nom de la nouvelle agence</label>
    <input type="text" class="form-control" id="nouvelle_agence" name="nom"
           placeholder="Nom de la nouvelle agence" maxlength="100" required>
    <button type="submit" class="btn btn-primary text-nowrap">Ajouter</button>
</form>

<div class="table-responsive">
<table class="table tableau-trajets align-middle">
    <thead><tr><th scope="col">Agence</th><th scope="col" class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($agences as $a): ?>
        <tr>
            <td>
                <form method="post" action="/admin/agences/<?= (int) $a['id_agence'] ?>/modifier"
                      class="d-flex gap-2 justify-content-center">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <label for="agence<?= (int) $a['id_agence'] ?>" class="visually-hidden">Nom de l'agence</label>
                    <input type="text" class="form-control form-control-sm" style="max-width: 280px;"
                           id="agence<?= (int) $a['id_agence'] ?>" name="nom"
                           value="<?= htmlspecialchars($a['nom']) ?>" maxlength="100" required>
                    <button type="submit" class="btn btn-sm btn-menu">Renommer</button>
                </form>
            </td>
            <td class="text-end actions">
                <form method="post" action="/admin/agences/<?= (int) $a['id_agence'] ?>/supprimer"
                      class="d-inline" onsubmit="return confirm('Supprimer cette agence ?');">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <button type="submit" class="lien-icone lien-icone--danger">
                        <i class="bi bi-trash" aria-hidden="true"></i>
                        <span class="visually-hidden">Supprimer l'agence <?= htmlspecialchars($a['nom']) ?></span>
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

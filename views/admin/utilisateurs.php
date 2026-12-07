<?php $titre = 'Utilisateurs'; require __DIR__ . '/../layout/header.php'; ?>

<h1 class="titre-page">Utilisateurs</h1>
<p class="text-muted">
    Les employés proviennent du système RH : l'application ne permet ni de les
    créer, ni de les modifier, ni de les supprimer.
</p>

<div class="table-responsive">
<table class="table tableau-trajets align-middle">
    <thead>
        <tr><th scope="col">Nom</th><th scope="col">Prénom</th>
            <th scope="col">Téléphone</th><th scope="col">Email</th><th scope="col">Rôle</th></tr>
    </thead>
    <tbody>
    <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['nom']) ?></td>
            <td><?= htmlspecialchars($u['prenom']) ?></td>
            <td><?= htmlspecialchars($u['telephone']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['role'] === 'admin' ? 'Administrateur' : 'Utilisateur' ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

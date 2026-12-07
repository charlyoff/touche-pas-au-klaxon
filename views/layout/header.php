<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titre) ? htmlspecialchars($titre) . ' — ' : '' ?>Touche pas au klaxon</title>
    <!-- Bootstrap recompile avec la palette du client (voir scss/app.scss) -->
    <link href="/assets/css/app.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <header class="bandeau d-flex flex-wrap align-items-center justify-content-between gap-2">
        <a href="<?= !empty($utilisateur) && $utilisateur['role'] === 'admin' ? '/admin' : '/' ?>"
           class="nom-appli">Touche pas au klaxon</a>

        <div class="d-flex align-items-center gap-2">
        <?php if (empty($utilisateur)): ?>
            <a href="/connexion" class="btn btn-secondary">Connexion</a>
        <?php else: ?>
            <?php if ($utilisateur['role'] === 'admin'): ?>
                <a href="/admin/utilisateurs" class="btn btn-menu">Utilisateurs</a>
                <a href="/admin/agences" class="btn btn-menu">Agences</a>
                <a href="/admin/trajets" class="btn btn-menu">Trajets</a>
            <?php else: ?>
                <a href="/trajet/creer" class="btn btn-secondary">Créer un trajet</a>
            <?php endif; ?>

            <span class="salutation">Bonjour <?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></span>

            <!-- La deconnexion modifie la session : elle passe donc en POST. -->
            <form method="post" action="/deconnexion" class="d-inline">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf ?? '') ?>">
                <button type="submit" class="btn btn-secondary">Déconnexion</button>
            </form>
        <?php endif; ?>
        </div>
    </header>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="flash flash--<?= htmlspecialchars($_SESSION['flash']['type']) ?>" role="status">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

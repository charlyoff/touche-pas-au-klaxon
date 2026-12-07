<?php $titre = 'Connexion'; require __DIR__ . '/../layout/header.php'; ?>

<h1 class="titre-page">Connexion</h1>

<form method="post" action="/connexion" class="formulaire">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

    <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" class="form-control" id="email" name="email" required autocomplete="username">
    </div>
    <div class="mb-3">
        <label for="mot_de_passe" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe"
               required autocomplete="current-password">
    </div>

    <button type="submit" class="btn btn-secondary">Se connecter</button>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>

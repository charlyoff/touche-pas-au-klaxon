<?php
/**
 * Formulaire de trajet, commun a la creation et a la modification.
 *
 * Variables attendues : $action, $trajet (ou null), $agences, $utilisateur,
 * $csrf, $erreurs.
 */
$valeur = static fn (string $champ, string $defaut = ''): string
    => htmlspecialchars((string) ($trajet[$champ] ?? $defaut));

$pourChampDate = static function (?string $brut): string {
    if ($brut === null || $brut === '') {
        return '';
    }
    $ts = strtotime(str_replace('T', ' ', $brut));
    return $ts === false ? '' : date('Y-m-d\TH:i', $ts);
};
?>

<?php if ($erreurs !== []): ?>
    <div class="alert alert-danger" role="alert">
        <p class="mb-2"><strong>Le formulaire contient des erreurs :</strong></p>
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($action) ?>" class="formulaire">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

    <fieldset class="mb-4">
        <legend class="h6">Personne à contacter</legend>
        <p class="text-muted small">
            Ces informations proviennent de votre fiche employé et ne sont pas modifiables.
        </p>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="aff_nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="aff_nom"
                       value="<?= htmlspecialchars($utilisateur['nom']) ?>" disabled>
            </div>
            <div class="col-md-3">
                <label for="aff_prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="aff_prenom"
                       value="<?= htmlspecialchars($utilisateur['prenom']) ?>" disabled>
            </div>
            <div class="col-md-3">
                <label for="aff_email" class="form-label">Email</label>
                <input type="text" class="form-control" id="aff_email"
                       value="<?= htmlspecialchars($utilisateur['email']) ?>" disabled>
            </div>
            <div class="col-md-3">
                <label for="aff_tel" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="aff_tel"
                       value="<?= htmlspecialchars($utilisateur['telephone']) ?>" disabled>
            </div>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend class="h6">Trajet</legend>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="id_agence_depart" class="form-label">Agence de départ</label>
                <select class="form-select" id="id_agence_depart" name="id_agence_depart" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($agences as $a): ?>
                        <option value="<?= (int) $a['id_agence'] ?>"
                            <?= (int) ($trajet['id_agence_depart'] ?? 0) === (int) $a['id_agence'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="gdh_depart" class="form-label">Date et heure de départ</label>
                <input type="datetime-local" class="form-control" id="gdh_depart" name="gdh_depart"
                       value="<?= htmlspecialchars($pourChampDate($trajet['gdh_depart'] ?? null)) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="id_agence_arrivee" class="form-label">Agence d'arrivée</label>
                <select class="form-select" id="id_agence_arrivee" name="id_agence_arrivee" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($agences as $a): ?>
                        <option value="<?= (int) $a['id_agence'] ?>"
                            <?= (int) ($trajet['id_agence_arrivee'] ?? 0) === (int) $a['id_agence'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="gdh_arrivee" class="form-label">Date et heure d'arrivée</label>
                <input type="datetime-local" class="form-control" id="gdh_arrivee" name="gdh_arrivee"
                       value="<?= htmlspecialchars($pourChampDate($trajet['gdh_arrivee'] ?? null)) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="places_total" class="form-label">Nombre total de places</label>
                <input type="number" class="form-control" id="places_total" name="places_total"
                       min="1" value="<?= $valeur('places_total') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="places_disponibles" class="form-label">Places disponibles</label>
                <input type="number" class="form-control" id="places_disponibles" name="places_disponibles"
                       min="0" value="<?= $valeur('places_disponibles') ?>" required>
            </div>
        </div>
    </fieldset>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="/" class="btn btn-menu">Annuler</a>
</form>

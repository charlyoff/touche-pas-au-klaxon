<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Acces aux employes.
 *
 * Le cahier des charges exclut la creation, la modification et la suppression
 * d'employes : cette table est alimentee depuis le systeme RH, l'application
 * ne fait que la lire.
 */
final class Utilisateur
{
    /** @return array<string, mixed>|null */
    public static function parEmail(string $email): ?array
    {
        $req = Database::get()->prepare('SELECT * FROM utilisateur WHERE email = ?');
        $req->execute([$email]);
        $utilisateur = $req->fetch();

        return $utilisateur === false ? null : $utilisateur;
    }

    /**
     * Le mot de passe n'est volontairement pas selectionne : il n'a aucune
     * raison de circuler jusqu'aux vues.
     *
     * @return list<array<string, mixed>>
     */
    public static function tous(): array
    {
        return Database::get()->query(
            'SELECT id_utilisateur, nom, prenom, telephone, email, role
               FROM utilisateur ORDER BY nom, prenom'
        )->fetchAll();
    }
}

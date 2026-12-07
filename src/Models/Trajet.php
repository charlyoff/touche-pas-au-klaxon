<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Acces aux trajets.
 *
 * Toutes les requetes sont preparees : aucune valeur venant de l'utilisateur
 * n'est concatenee dans du SQL.
 */
final class Trajet
{
    /** Colonnes jointes, communes aux listes affichees. */
    private const SELECT_LISTE = '
        SELECT t.*,
               ad.nom AS agence_depart,
               aa.nom AS agence_arrivee,
               u.nom AS nom_auteur, u.prenom AS prenom_auteur,
               u.telephone, u.email
        FROM trajet t
        JOIN agence ad      ON t.id_agence_depart  = ad.id_agence
        JOIN agence aa      ON t.id_agence_arrivee = aa.id_agence
        JOIN utilisateur u  ON t.id_utilisateur    = u.id_utilisateur';

    /**
     * Trajets affiches sur la page d'accueil.
     *
     * Le cahier des charges impose deux filtres : il doit rester des places,
     * et les trajets passes ne doivent pas apparaitre. Le second est facile
     * a oublier, et ne se voit que si le jeu d'essais contient des dates
     * passees — c'est pour cela qu'il en contient.
     *
     * @return list<array<string, mixed>>
     */
    public static function disponibles(): array
    {
        $sql = self::SELECT_LISTE . '
            WHERE t.places_disponibles > 0
              AND t.gdh_depart > NOW()
            ORDER BY t.gdh_depart ASC';

        return Database::get()->query($sql)->fetchAll();
    }

    /**
     * Tous les trajets, passes compris : reserve au tableau de bord.
     *
     * @return list<array<string, mixed>>
     */
    public static function tous(): array
    {
        return Database::get()->query(self::SELECT_LISTE . ' ORDER BY t.gdh_depart DESC')->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function trouver(int $id): ?array
    {
        $req = Database::get()->prepare('SELECT * FROM trajet WHERE id_trajet = ?');
        $req->execute([$id]);
        $trajet = $req->fetch();

        return $trajet === false ? null : $trajet;
    }

    /**
     * Indique si un trajet appartient bien a un utilisateur donne.
     *
     * Appele avant toute modification ou suppression : c'est ce controle qui
     * empeche un employe de toucher au trajet d'un collegue en changeant
     * l'identifiant dans l'URL.
     */
    public static function appartientA(int $idTrajet, int $idUtilisateur): bool
    {
        $req = Database::get()->prepare('SELECT 1 FROM trajet WHERE id_trajet = ? AND id_utilisateur = ?');
        $req->execute([$idTrajet, $idUtilisateur]);

        return $req->fetchColumn() !== false;
    }

    /**
     * @param array<string, mixed> $d
     */
    public static function creer(array $d): bool
    {
        $req = Database::get()->prepare(
            'INSERT INTO trajet (id_agence_depart, id_agence_arrivee, gdh_depart,
                                 gdh_arrivee, places_total, places_disponibles, id_utilisateur)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        return $req->execute([
            $d['id_agence_depart'], $d['id_agence_arrivee'], $d['gdh_depart'],
            $d['gdh_arrivee'], $d['places_total'], $d['places_disponibles'], $d['id_utilisateur'],
        ]);
    }

    /**
     * @param array<string, mixed> $d
     */
    public static function modifier(int $id, array $d): bool
    {
        $req = Database::get()->prepare(
            'UPDATE trajet
                SET id_agence_depart = ?, id_agence_arrivee = ?, gdh_depart = ?,
                    gdh_arrivee = ?, places_total = ?, places_disponibles = ?
              WHERE id_trajet = ?'
        );

        return $req->execute([
            $d['id_agence_depart'], $d['id_agence_arrivee'], $d['gdh_depart'],
            $d['gdh_arrivee'], $d['places_total'], $d['places_disponibles'], $id,
        ]);
    }

    public static function supprimer(int $id): bool
    {
        $req = Database::get()->prepare('DELETE FROM trajet WHERE id_trajet = ?');

        return $req->execute([$id]);
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Agence;
use App\Models\Trajet;
use App\Services\ValidateurTrajet;

/**
 * Creation, modification et suppression des trajets par leur auteur.
 */
final class TrajetController extends Controller
{
    public function formulaireCreation(): void
    {
        $utilisateur = $this->exigerConnexion();

        $this->render('trajet/creer', [
            'utilisateur' => $utilisateur,
            'agences'     => Agence::toutes(),
            'csrf'        => $this->jetonCsrf(),
            'erreurs'     => [],
            'trajet'      => null,
        ]);
    }

    public function creer(): void
    {
        $utilisateur = $this->exigerConnexion();
        $this->verifierCsrf();

        $donnees = $this->donneesDuFormulaire();
        $erreurs = ValidateurTrajet::valider($donnees);

        if ($erreurs !== []) {
            $this->render('trajet/creer', [
                'utilisateur' => $utilisateur,
                'agences'     => Agence::toutes(),
                'csrf'        => $this->jetonCsrf(),
                'erreurs'     => $erreurs,
                'trajet'      => $donnees,
            ]);
            return;
        }

        $donnees['gdh_depart']  = ValidateurTrajet::versFormatSql((string) $donnees['gdh_depart']);
        $donnees['gdh_arrivee'] = ValidateurTrajet::versFormatSql((string) $donnees['gdh_arrivee']);
        $donnees['id_utilisateur'] = $utilisateur['id'];

        Trajet::creer($donnees);
        $this->flash('Le trajet a été créé.');
        $this->redirect('/');
    }

    public function formulaireModification(string $id): void
    {
        $utilisateur = $this->exigerConnexion();
        $idTrajet = (int) $id;

        $this->exigerProprietaire($idTrajet, $utilisateur['id']);

        $this->render('trajet/modifier', [
            'utilisateur' => $utilisateur,
            'agences'     => Agence::toutes(),
            'csrf'        => $this->jetonCsrf(),
            'erreurs'     => [],
            'trajet'      => Trajet::trouver($idTrajet),
        ]);
    }

    public function modifier(string $id): void
    {
        $utilisateur = $this->exigerConnexion();
        $this->verifierCsrf();

        $idTrajet = (int) $id;
        $this->exigerProprietaire($idTrajet, $utilisateur['id']);

        $donnees = $this->donneesDuFormulaire();
        $erreurs = ValidateurTrajet::valider($donnees);

        if ($erreurs !== []) {
            $donnees['id_trajet'] = $idTrajet;
            $this->render('trajet/modifier', [
                'utilisateur' => $utilisateur,
                'agences'     => Agence::toutes(),
                'csrf'        => $this->jetonCsrf(),
                'erreurs'     => $erreurs,
                'trajet'      => $donnees,
            ]);
            return;
        }

        $donnees['gdh_depart']  = ValidateurTrajet::versFormatSql((string) $donnees['gdh_depart']);
        $donnees['gdh_arrivee'] = ValidateurTrajet::versFormatSql((string) $donnees['gdh_arrivee']);

        Trajet::modifier($idTrajet, $donnees);
        $this->flash('Le trajet a été modifié.');
        $this->redirect('/');
    }

    public function supprimer(string $id): void
    {
        $utilisateur = $this->exigerConnexion();
        $this->verifierCsrf();

        $idTrajet = (int) $id;
        $this->exigerProprietaire($idTrajet, $utilisateur['id']);

        Trajet::supprimer($idTrajet);
        $this->flash('Le trajet a été supprimé.');
        $this->redirect('/');
    }

    /**
     * Refuse l'acces si le trajet n'existe pas ou n'appartient pas a l'employe.
     */
    private function exigerProprietaire(int $idTrajet, int $idUtilisateur): void
    {
        if (!Trajet::appartientA($idTrajet, $idUtilisateur)) {
            $this->interdit();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function donneesDuFormulaire(): array
    {
        return [
            'id_agence_depart'   => (int) ($_POST['id_agence_depart'] ?? 0),
            'id_agence_arrivee'  => (int) ($_POST['id_agence_arrivee'] ?? 0),
            'gdh_depart'         => (string) ($_POST['gdh_depart'] ?? ''),
            'gdh_arrivee'        => (string) ($_POST['gdh_arrivee'] ?? ''),
            'places_total'       => (int) ($_POST['places_total'] ?? 0),
            'places_disponibles' => (int) ($_POST['places_disponibles'] ?? 0),
        ];
    }
}

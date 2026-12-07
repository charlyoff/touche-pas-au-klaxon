<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Agence;
use App\Models\Trajet;
use App\Models\Utilisateur;

/**
 * Tableau de bord de l'administrateur.
 *
 * Chaque methode publique commence par exigerAdmin() : c'est le seul endroit
 * ou le role est verifie, et il l'est systematiquement. Masquer le menu dans
 * la vue ne protege rien, puisque les URL restent saisissables.
 */
final class AdminController extends Controller
{
    public function tableauDeBord(): void
    {
        $utilisateur = $this->exigerAdmin();

        $this->render('admin/dashboard', [
            'utilisateur' => $utilisateur,
            'csrf'        => $this->jetonCsrf(),
            'nbUsers'     => count(Utilisateur::tous()),
            'nbAgences'   => count(Agence::toutes()),
            'nbTrajets'   => count(Trajet::tous()),
        ]);
    }

    public function utilisateurs(): void
    {
        $utilisateur = $this->exigerAdmin();

        $this->render('admin/utilisateurs', [
            'utilisateur'  => $utilisateur,
            'csrf'         => $this->jetonCsrf(),
            'utilisateurs' => Utilisateur::tous(),
        ]);
    }

    public function agences(): void
    {
        $utilisateur = $this->exigerAdmin();

        $this->render('admin/agences', [
            'utilisateur' => $utilisateur,
            'csrf'        => $this->jetonCsrf(),
            'agences'     => Agence::toutes(),
        ]);
    }

    public function creerAgence(): void
    {
        $this->exigerAdmin();
        $this->verifierCsrf();

        $nom = trim((string) ($_POST['nom'] ?? ''));

        if ($nom === '') {
            $this->flash("Le nom de l'agence est obligatoire.", 'erreur');
        } elseif (Agence::creer($nom)) {
            $this->flash("L'agence a été créée.");
        } else {
            $this->flash("L'agence n'a pas pu être créée.", 'erreur');
        }

        $this->redirect('/admin/agences');
    }

    public function modifierAgence(string $id): void
    {
        $this->exigerAdmin();
        $this->verifierCsrf();

        $nom = trim((string) ($_POST['nom'] ?? ''));

        if ($nom === '') {
            $this->flash("Le nom de l'agence est obligatoire.", 'erreur');
        } else {
            Agence::modifier((int) $id, $nom);
            $this->flash("L'agence a été modifiée.");
        }

        $this->redirect('/admin/agences');
    }

    public function supprimerAgence(string $id): void
    {
        $this->exigerAdmin();
        $this->verifierCsrf();

        $idAgence = (int) $id;
        $nbTrajets = Agence::nombreDeTrajets($idAgence);

        // On previent plutot que de laisser la cle etrangere renvoyer une
        // erreur SQL que l'administrateur ne saurait pas interpreter.
        if ($nbTrajets > 0) {
            $this->flash(
                "Cette agence est utilisée par {$nbTrajets} trajet(s) : elle ne peut pas être supprimée.",
                'erreur'
            );
        } else {
            Agence::supprimer($idAgence);
            $this->flash("L'agence a été supprimée.");
        }

        $this->redirect('/admin/agences');
    }

    public function trajets(): void
    {
        $utilisateur = $this->exigerAdmin();

        $this->render('admin/trajets', [
            'utilisateur' => $utilisateur,
            'csrf'        => $this->jetonCsrf(),
            'trajets'     => Trajet::tous(),
        ]);
    }

    public function supprimerTrajet(string $id): void
    {
        $this->exigerAdmin();
        $this->verifierCsrf();

        Trajet::supprimer((int) $id);
        $this->flash('Le trajet a été supprimé.');
        $this->redirect('/admin/trajets');
    }
}

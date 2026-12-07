<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Utilisateur;

/**
 * Connexion et deconnexion des employes.
 */
final class AuthController extends Controller
{
    public function formulaire(): void
    {
        $this->render('auth/login', [
            'utilisateur' => null,
            'csrf'        => $this->jetonCsrf(),
        ]);
    }

    public function connexion(): void
    {
        $this->verifierCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

        $employe = Utilisateur::parEmail($email);

        // Un seul message pour un email inconnu comme pour un mot de passe
        // faux : distinguer les deux reviendrait a confirmer quelles adresses
        // existent dans l'entreprise.
        if ($employe === null || !password_verify($motDePasse, $employe['mot_de_passe'])) {
            $this->flash('Identifiants incorrects.', 'erreur');
            $this->redirect('/connexion');
        }

        // Nouvel identifiant de session apres authentification, pour qu'un
        // identifiant obtenu avant la connexion ne donne aucun droit.
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id'        => (int) $employe['id_utilisateur'],
            'nom'       => $employe['nom'],
            'prenom'    => $employe['prenom'],
            'email'     => $employe['email'],
            'telephone' => $employe['telephone'],
            'role'      => $employe['role'],
        ];

        $this->redirect($employe['role'] === 'admin' ? '/admin' : '/');
    }

    public function deconnexion(): void
    {
        $_SESSION = [];
        session_destroy();

        $this->redirect('/');
    }
}

<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Classe mere des controleurs.
 *
 * Regroupe ce dont tous les controleurs ont besoin : affichage d'une vue,
 * redirection, messages flash, controle d'acces et protection CSRF.
 */
abstract class Controller
{
    /**
     * Affiche une vue.
     *
     * @param string               $vue     Chemin de la vue, sans l'extension.
     * @param array<string, mixed> $donnees Variables mises a disposition de la vue.
     */
    protected function render(string $vue, array $donnees = []): void
    {
        extract($donnees, EXTR_SKIP);
        require dirname(__DIR__, 2) . '/views/' . $vue . '.php';
    }

    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Enregistre un message affiche une seule fois, apres redirection.
     *
     * @param 'succes'|'erreur' $type
     */
    protected function flash(string $message, string $type = 'succes'): void
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }

    /**
     * @return array{id: int, nom: string, prenom: string, email: string, telephone: string, role: string}|null
     */
    protected function utilisateurConnecte(): ?array
    {
        return $_SESSION['utilisateur'] ?? null;
    }

    /**
     * Interrompt la requete si personne n'est connecte.
     *
     * @return array{id: int, nom: string, prenom: string, email: string, telephone: string, role: string}
     */
    protected function exigerConnexion(): array
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            $this->redirect('/connexion');
        }
        return $utilisateur;
    }

    /**
     * Interrompt la requete si l'utilisateur n'est pas administrateur.
     *
     * Verifier le role ici, et non dans la vue, est essentiel : masquer un
     * bouton n'empeche personne de saisir l'URL directement.
     *
     * @return array{id: int, nom: string, prenom: string, email: string, telephone: string, role: string}
     */
    protected function exigerAdmin(): array
    {
        $utilisateur = $this->exigerConnexion();
        if ($utilisateur['role'] !== 'admin') {
            $this->interdit();
        }
        return $utilisateur;
    }

    protected function interdit(): never
    {
        http_response_code(403);
        require dirname(__DIR__, 2) . '/views/403.php';
        exit;
    }

    /**
     * Jeton anti-CSRF de la session, cree au premier appel.
     */
    protected function jetonCsrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    /**
     * Rejette la requete si le jeton CSRF envoye ne correspond pas.
     *
     * Sans ce controle, un autre site pourrait faire executer une ecriture
     * au visiteur a son insu, en profitant de son cookie de session.
     */
    protected function verifierCsrf(): void
    {
        $recu = $_POST['csrf'] ?? '';
        if (!is_string($recu) || !hash_equals($_SESSION['csrf'] ?? '', $recu)) {
            $this->interdit();
        }
    }
}

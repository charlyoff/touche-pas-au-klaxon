<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Trajet;

/**
 * Page d'accueil : la liste publique des trajets encore disponibles.
 */
final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', [
            'trajets'     => Trajet::disponibles(),
            'utilisateur' => $this->utilisateurConnecte(),
            'csrf'        => $this->jetonCsrf(),
        ]);
    }
}

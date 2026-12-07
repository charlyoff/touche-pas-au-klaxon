<?php

declare(strict_types=1);

/**
 * Point d'entree unique de l'application.
 *
 * Toutes les requetes passent par ce fichier (voir .htaccess) : c'est lui qui
 * demarre la session puis confie l'URL au routeur.
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use Buki\Router\Router;

session_start([
    'cookie_httponly' => true,  // le cookie de session reste invisible au JavaScript
    'cookie_samesite' => 'Lax', // il n'est pas envoye depuis un autre site
]);

$router = new Router([
    'base_folder' => dirname(__DIR__),
    'paths'       => ['controllers' => 'src/Controllers'],
    'namespaces'  => ['controllers' => 'App\Controllers'],
]);

// --- Pages publiques ---------------------------------------------------
$router->get('/', 'HomeController@index');
$router->get('/connexion', 'AuthController@formulaire');
$router->post('/connexion', 'AuthController@connexion');
$router->post('/deconnexion', 'AuthController@deconnexion');

// --- Trajets (employe connecte, auteur du trajet) ----------------------
// Les ecritures sont toutes en POST : une requete GET ne doit jamais
// modifier ni supprimer de donnees.
$router->get('/trajet/creer', 'TrajetController@formulaireCreation');
$router->post('/trajet/creer', 'TrajetController@creer');
$router->get('/trajet/:id/modifier', 'TrajetController@formulaireModification');
$router->post('/trajet/:id/modifier', 'TrajetController@modifier');
$router->post('/trajet/:id/supprimer', 'TrajetController@supprimer');

// --- Tableau de bord (administrateur) ----------------------------------
$router->group('/admin', function (Router $router): void {
    $router->get('/', 'AdminController@tableauDeBord');
    $router->get('/utilisateurs', 'AdminController@utilisateurs');
    $router->get('/agences', 'AdminController@agences');
    $router->post('/agences/creer', 'AdminController@creerAgence');
    $router->post('/agences/:id/modifier', 'AdminController@modifierAgence');
    $router->post('/agences/:id/supprimer', 'AdminController@supprimerAgence');
    $router->get('/trajets', 'AdminController@trajets');
    $router->post('/trajets/:id/supprimer', 'AdminController@supprimerTrajet');
});

$router->notFound(static function (): void {
    http_response_code(404);
    require dirname(__DIR__) . '/views/404.php';
});

$router->run();

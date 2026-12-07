<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Point d'acces unique a la base de donnees.
 *
 * La connexion PDO est creee une seule fois puis reutilisee : ouvrir une
 * connexion par requete serait inutilement couteux.
 */
final class Database
{
    private static ?PDO $pdo = null;

    /**
     * Retourne la connexion PDO, en la creant au premier appel.
     *
     * @throws RuntimeException si la base est injoignable.
     */
    public static function get(): PDO
    {
        if (self::$pdo === null) {
            /** @var array{db: array{host: string, name: string, user: string, pass: string}} $config */
            $config = require dirname(__DIR__, 2) . '/config/config.php';
            $db = $config['db'];

            try {
                self::$pdo = new PDO(
                    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['name']),
                    $db['user'],
                    $db['pass'],
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        // Les requetes sont reellement preparees par le SGBD,
                        // et non simulees par PDO : la protection contre les
                        // injections SQL ne depend plus de l'echappement local.
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                // Le message d'origine contient l'identifiant et l'hote :
                // il ne doit pas remonter jusqu'au navigateur.
                throw new RuntimeException('Connexion a la base de donnees impossible.', 0, $e);
            }
        }

        return self::$pdo;
    }

    /**
     * Remplace la connexion, uniquement pour les tests automatises.
     */
    public static function setPdo(?PDO $pdo): void
    {
        self::$pdo = $pdo;
    }
}

<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Core\Database;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Socle des tests qui ecrivent en base.
 *
 * Le schema est recree avant chaque test : chaque test part donc du meme
 * etat, et leur ordre d'execution n'a aucune importance.
 */
abstract class BaseDeTest extends TestCase
{
    protected PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO(TEST_DB_DSN, TEST_DB_USER, TEST_DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        // Les modeles passent par Database::get() : on lui donne la connexion
        // de test plutot que celle de l'application.
        Database::setPdo($this->pdo);

        $this->creerSchema();
        $this->insererDonneesMinimales();
    }

    protected function tearDown(): void
    {
        Database::setPdo(null);
    }

    private function creerSchema(): void
    {
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach (['trajet', 'utilisateur', 'agence'] as $table) {
            $this->pdo->exec("DROP TABLE IF EXISTS {$table}");
        }
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        $this->pdo->exec('CREATE TABLE agence (
            id_agence INT NOT NULL AUTO_INCREMENT,
            nom VARCHAR(100) NOT NULL,
            PRIMARY KEY (id_agence),
            CONSTRAINT uq_agence_nom UNIQUE (nom)
        ) ENGINE=InnoDB');

        $this->pdo->exec("CREATE TABLE utilisateur (
            id_utilisateur INT NOT NULL AUTO_INCREMENT,
            nom VARCHAR(100) NOT NULL,
            prenom VARCHAR(100) NOT NULL,
            telephone VARCHAR(20) NOT NULL,
            email VARCHAR(180) NOT NULL,
            mot_de_passe VARCHAR(255) NOT NULL,
            role ENUM('utilisateur','admin') NOT NULL DEFAULT 'utilisateur',
            PRIMARY KEY (id_utilisateur),
            CONSTRAINT uq_utilisateur_email UNIQUE (email)
        ) ENGINE=InnoDB");

        $this->pdo->exec('CREATE TABLE trajet (
            id_trajet INT NOT NULL AUTO_INCREMENT,
            id_agence_depart INT NOT NULL,
            id_agence_arrivee INT NOT NULL,
            gdh_depart DATETIME NOT NULL,
            gdh_arrivee DATETIME NOT NULL,
            places_total INT NOT NULL,
            places_disponibles INT NOT NULL,
            id_utilisateur INT NOT NULL,
            PRIMARY KEY (id_trajet),
            CONSTRAINT fk_t_dep FOREIGN KEY (id_agence_depart) REFERENCES agence(id_agence),
            CONSTRAINT fk_t_arr FOREIGN KEY (id_agence_arrivee) REFERENCES agence(id_agence),
            CONSTRAINT fk_t_aut FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
            CONSTRAINT ck_agences_differentes CHECK (id_agence_depart <> id_agence_arrivee),
            CONSTRAINT ck_arrivee_apres_depart CHECK (gdh_arrivee > gdh_depart),
            CONSTRAINT ck_places_total_positif CHECK (places_total > 0),
            CONSTRAINT ck_places_disponibles CHECK (places_disponibles >= 0 AND places_disponibles <= places_total)
        ) ENGINE=InnoDB');
    }

    private function insererDonneesMinimales(): void
    {
        $this->pdo->exec("INSERT INTO agence (id_agence, nom) VALUES (1,'Paris'), (2,'Lyon'), (3,'Nice')");
        $this->pdo->exec("INSERT INTO utilisateur (id_utilisateur, nom, prenom, telephone, email, mot_de_passe, role)
            VALUES (1,'Martin','Alexandre','0612345678','alexandre.martin@email.fr','x','admin'),
                   (2,'Dubois','Sophie','0698765432','sophie.dubois@email.fr','x','utilisateur')");
    }

    /**
     * @param array<string, mixed> $remplacements
     * @return array<string, mixed>
     */
    protected function donneesTrajet(array $remplacements = []): array
    {
        return array_merge([
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'gdh_depart'         => '2027-06-01 08:00:00',
            'gdh_arrivee'        => '2027-06-01 12:00:00',
            'places_total'       => 4,
            'places_disponibles' => 3,
            'id_utilisateur'     => 2,
        ], $remplacements);
    }
}

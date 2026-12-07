<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Trajet;
use PDOException;
use Tests\Support\BaseDeTest;

/**
 * Couvre les ecritures du modele Trajet.
 *
 * Le cahier des charges demande que les tests couvrent au minimum les
 * operations qui ecrivent dans la base : creation, modification, suppression.
 */
final class TrajetEcritureTest extends BaseDeTest
{
    public function testLaCreationEnregistreLeTrajet(): void
    {
        self::assertTrue(Trajet::creer($this->donneesTrajet()));

        $trajets = $this->pdo->query('SELECT * FROM trajet')->fetchAll();

        self::assertCount(1, $trajets);
        self::assertSame(1, (int) $trajets[0]['id_agence_depart']);
        self::assertSame(2, (int) $trajets[0]['id_agence_arrivee']);
        self::assertSame(3, (int) $trajets[0]['places_disponibles']);
    }

    public function testLaModificationMetAJourLesChamps(): void
    {
        Trajet::creer($this->donneesTrajet());
        $id = (int) $this->pdo->lastInsertId();

        self::assertTrue(Trajet::modifier($id, $this->donneesTrajet([
            'id_agence_arrivee'  => 3,
            'places_total'       => 2,
            'places_disponibles' => 1,
        ])));

        $trajet = Trajet::trouver($id);

        self::assertNotNull($trajet);
        self::assertSame(3, (int) $trajet['id_agence_arrivee']);
        self::assertSame(1, (int) $trajet['places_disponibles']);
    }

    public function testLaSuppressionRetireLeTrajet(): void
    {
        Trajet::creer($this->donneesTrajet());
        $id = (int) $this->pdo->lastInsertId();

        self::assertTrue(Trajet::supprimer($id));
        self::assertNull(Trajet::trouver($id));
    }

    public function testLaBaseRefuseDeuxAgencesIdentiques(): void
    {
        $this->expectException(PDOException::class);

        Trajet::creer($this->donneesTrajet(['id_agence_arrivee' => 1]));
    }

    public function testLaBaseRefuseUneArriveeAvantLeDepart(): void
    {
        $this->expectException(PDOException::class);

        Trajet::creer($this->donneesTrajet(['gdh_arrivee' => '2027-06-01 06:00:00']));
    }

    public function testLaBaseRefusePlusDePlacesLibresQueDePlacesTotales(): void
    {
        $this->expectException(PDOException::class);

        Trajet::creer($this->donneesTrajet(['places_total' => 2, 'places_disponibles' => 5]));
    }

    public function testUnTrajetAppartientASonAuteurEtPasAUnAutre(): void
    {
        Trajet::creer($this->donneesTrajet(['id_utilisateur' => 2]));
        $id = (int) $this->pdo->lastInsertId();

        self::assertTrue(Trajet::appartientA($id, 2), "l'auteur doit etre reconnu");
        self::assertFalse(Trajet::appartientA($id, 1), "un autre employe ne doit pas l'etre");
    }

    public function testLAccueilNAfficheNiLesTrajetsPassesNiLesTrajetsComplets(): void
    {
        // Un trajet a venir avec des places : il doit apparaitre.
        Trajet::creer($this->donneesTrajet([
            'gdh_depart'  => (new \DateTime('+5 days'))->format('Y-m-d H:i:s'),
            'gdh_arrivee' => (new \DateTime('+5 days +4 hours'))->format('Y-m-d H:i:s'),
        ]));
        // Un trajet deja parti : il ne doit pas apparaitre.
        Trajet::creer($this->donneesTrajet([
            'gdh_depart'  => (new \DateTime('-5 days'))->format('Y-m-d H:i:s'),
            'gdh_arrivee' => (new \DateTime('-5 days +4 hours'))->format('Y-m-d H:i:s'),
        ]));
        // Un trajet complet : il ne doit pas apparaitre non plus.
        Trajet::creer($this->donneesTrajet([
            'gdh_depart'         => (new \DateTime('+6 days'))->format('Y-m-d H:i:s'),
            'gdh_arrivee'        => (new \DateTime('+6 days +4 hours'))->format('Y-m-d H:i:s'),
            'places_disponibles' => 0,
        ]));

        self::assertCount(1, Trajet::disponibles());
        self::assertCount(3, Trajet::tous(), 'le tableau de bord, lui, les voit tous');
    }

    public function testLesTrajetsPartentAvecLeurAuteur(): void
    {
        Trajet::creer($this->donneesTrajet(['id_utilisateur' => 2]));

        $this->pdo->exec('DELETE FROM utilisateur WHERE id_utilisateur = 2');

        self::assertSame(0, (int) $this->pdo->query('SELECT COUNT(*) FROM trajet')->fetchColumn());
    }
}

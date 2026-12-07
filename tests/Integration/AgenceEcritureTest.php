<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Agence;
use App\Models\Trajet;
use PDOException;
use Tests\Support\BaseDeTest;

/**
 * Couvre les ecritures du modele Agence, reservees a l'administrateur.
 */
final class AgenceEcritureTest extends BaseDeTest
{
    public function testLaCreationAjouteUneAgence(): void
    {
        self::assertTrue(Agence::creer('Bordeaux'));
        self::assertCount(4, Agence::toutes());
    }

    public function testLeNomEstDebarasseDesEspacesInutiles(): void
    {
        Agence::creer('   Rennes   ');

        $noms = array_column(Agence::toutes(), 'nom');

        self::assertContains('Rennes', $noms);
    }

    public function testDeuxAgencesNePeuventPasPorterLeMemeNom(): void
    {
        $this->expectException(PDOException::class);

        Agence::creer('Paris');
    }

    public function testLaModificationRenommeLAgence(): void
    {
        self::assertTrue(Agence::modifier(3, 'Nice Sophia'));

        $agence = Agence::trouver(3);

        self::assertNotNull($agence);
        self::assertSame('Nice Sophia', $agence['nom']);
    }

    public function testLaSuppressionRetireUneAgenceInutilisee(): void
    {
        self::assertTrue(Agence::supprimer(3));
        self::assertNull(Agence::trouver(3));
    }

    public function testOnCompteLesTrajetsAvantDeSupprimerUneAgence(): void
    {
        Trajet::creer($this->donneesTrajet());

        // L'agence 1 est utilisee au depart, la 3 n'est utilisee nulle part.
        self::assertSame(1, Agence::nombreDeTrajets(1));
        self::assertSame(0, Agence::nombreDeTrajets(3));
    }

    public function testLaBaseRefuseDeSupprimerUneAgenceUtilisee(): void
    {
        Trajet::creer($this->donneesTrajet());

        $this->expectException(PDOException::class);

        Agence::supprimer(1);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\ValidateurTrajet;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Verifie les regles de coherence imposees par le cahier des charges.
 */
final class ValidateurTrajetTest extends TestCase
{
    /**
     * @param array<string, int|string> $remplacements
     * @return array<string, mixed>
     */
    private function trajetValide(array $remplacements = []): array
    {
        return array_merge([
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'gdh_depart'         => '2027-06-01T08:00',
            'gdh_arrivee'        => '2027-06-01T12:00',
            'places_total'       => 4,
            'places_disponibles' => 3,
        ], $remplacements);
    }

    public function testUnTrajetCoherentEstAccepte(): void
    {
        self::assertSame([], ValidateurTrajet::valider($this->trajetValide()));
    }

    public function testLesDeuxAgencesDoiventEtreDifferentes(): void
    {
        $erreurs = ValidateurTrajet::valider($this->trajetValide(['id_agence_arrivee' => 1]));

        self::assertCount(1, $erreurs);
        self::assertStringContainsString('différentes', $erreurs[0]);
    }

    public function testOnNePeutPasArriverAvantDePartir(): void
    {
        $erreurs = ValidateurTrajet::valider($this->trajetValide(['gdh_arrivee' => '2027-06-01T06:00']));

        self::assertStringContainsString('postérieure au départ', implode(' ', $erreurs));
    }

    public function testArriveeEtDepartNePeuventPasEtreSimultanes(): void
    {
        $erreurs = ValidateurTrajet::valider($this->trajetValide(['gdh_arrivee' => '2027-06-01T08:00']));

        self::assertNotEmpty($erreurs);
    }

    public function testLesPlacesDisponiblesNeDepassentPasLeTotal(): void
    {
        $erreurs = ValidateurTrajet::valider($this->trajetValide(['places_disponibles' => 9]));

        self::assertStringContainsString('dépasser', implode(' ', $erreurs));
    }

    public function testLeNombreTotalDePlacesDoitEtrePositif(): void
    {
        $erreurs = ValidateurTrajet::valider($this->trajetValide(['places_total' => 0]));

        self::assertNotEmpty($erreurs);
    }

    public function testUnTrajetVideCumuleLesErreurs(): void
    {
        $erreurs = ValidateurTrajet::valider([]);

        // Agences manquantes, deux dates invalides, total de places a zero.
        self::assertGreaterThanOrEqual(4, count($erreurs));
    }

    #[DataProvider('formatsDeDate')]
    public function testLesDeuxFormatsDuNavigateurSontAcceptes(string $saisie, string $attendu): void
    {
        self::assertSame($attendu, ValidateurTrajet::versFormatSql($saisie));
    }

    /** @return list<array{string, string}> */
    public static function formatsDeDate(): array
    {
        return [
            ['2027-06-01T08:30',    '2027-06-01 08:30:00'],
            ['2027-06-01T08:30:45', '2027-06-01 08:30:45'],
            ['2027-06-01 08:30',    '2027-06-01 08:30:00'],
            ['n-importe-quoi',      ''],
        ];
    }
}

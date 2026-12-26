<?php

namespace Tests\Unit;

use App\Validation\ReservationValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ReservationValidatorTest extends TestCase
{
    public function test_email_invalide(): void
    {
        $validator = new ReservationValidator();

        $data = [
            'salle_id' => '2',
            'responsable' => 'Ablaye Sarr',
            'email' => 'email-invalide',
            'motif' => 'Cours de PHP',
            'date_debut' => '2030-09-10 14:00',
            'date_fin' => '2030-09-10 16:00',
        ];

        $result = $validator->validate($data);

        $this->assertFalse($result->isValid());
        $this->assertArrayHasKey('email', $result->errors());
    }
    public function test_responsable_vide(): void
    {
        $validator = new ReservationValidator();

        $data = [
            'salle_id' => '2',
            'responsable' => '',
            'email' => 'ablaye@example.com',
            'motif' => 'Cours de PHP',
            'date_debut' => '2030-09-10 14:00',
            'date_fin' => '2030-09-10 16:00',
        ];

        $result = $validator->validate($data);

        $this->assertFalse($result->isValid());
        $this->assertArrayHasKey('responsable', $result->errors());
    }
    public function test_date_invalide(): void
    {
        $validator = new ReservationValidator();

        $data = [
            'salle_id' => '2',
            'responsable' => 'Ablaye Sarr',
            'email' => 'ablaye@example.com',
            'motif' => 'Cours de PHP',
            'date_debut' => '',
            'date_fin' => '2030-09-10 16:00',
        ];

        $result = $validator->validate($data);

        $this->assertFalse($result->isValid());
        $this->assertArrayHasKey('date_debut', $result->errors());
    }

    #[DataProvider('datesIncorrectes')]
    public function test_date_incorrecte(string $date): void
    {
        $result = (new ReservationValidator())->validate(
            $this->donneesValides(['date_debut' => $date])
        );

        $this->assertFalse($result->isValid());
        $this->assertSame(['date_debut'], array_keys($result->errors()));
    }

    public static function datesIncorrectes(): array
    {
        return [
            'texte' => ['pas-une-date'],
            'jour inexistant' => ['2030-02-31T10:00'],
            'expression relative' => ['tomorrow'],
        ];
    }

    public function test_donnees_valides_du_formulaire(): void
    {
        $result = (new ReservationValidator())->validate(
            $this->donneesValides(['responsable' => str_repeat('a', 120)])
        );

        $this->assertTrue($result->isValid());
        $this->assertSame(2, $result->data()['salle_id']);
    }

    public function test_toutes_les_erreurs_sont_retournees(): void
    {
        $result = (new ReservationValidator())->validate(
            $this->donneesValides([
                'responsable' => '   ',
                'email' => 'adresse-invalide',
                'motif' => 'TP',
            ])
        );

        $this->assertSame(
            ['responsable', 'email', 'motif'],
            array_keys($result->errors())
        );
    }

    private function donneesValides(array $remplacements = []): array
    {
        return array_merge([
            'salle_id' => '2',
            'responsable' => 'Awa Ndiaye',
            'email' => 'awa.ndiaye@universite.sn',
            'motif' => 'Cours d\'architecture logicielle',
            'date_debut' => '2030-09-10T10:00',
            'date_fin' => '2030-09-10T12:00',
        ], $remplacements);
    }
}

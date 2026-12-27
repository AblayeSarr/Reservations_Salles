<?php

namespace Tests\Unit;

use App\DTO\CreerReservationDTO;
use App\Model\Reservation;
use App\Service\CreerReservationService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CreerReservationServiceTest extends TestCase
{
    public function test_creation_valide_d_une_reservation(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 14:00:00'),
            new \DateTimeImmutable('2030-09-10 16:00:00')
        );

        $reservation = $service->creer($dto);

        $this->assertInstanceOf(
            Reservation::class,
            $reservation
        );
    }

    public function test_creation_echoue_si_la_salle_n_existe_pas(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            999,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 10:00:00'),
            new \DateTimeImmutable('2030-09-10 12:00:00')
        );

        $this->expectException(
            \App\Exception\SalleIndisponibleException::class
        );

        $this->expectExceptionMessage('La salle demandée n’existe pas.');

        $service->creer($dto);
    }

    public function test_creation_echoue_si_la_salle_est_inactive(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            5,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 10:00:00'),
            new \DateTimeImmutable('2030-09-10 12:00:00')
        );

        $this->expectException(
            \App\Exception\SalleIndisponibleException::class
        );

        $this->expectExceptionMessage('Cette salle ne peut pas être réservée.');

        $service->creer($dto);
    }

    public function test_creation_echoue_si_la_date_de_fin_est_avant_la_date_de_debut(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 14:00:00'),
            new \DateTimeImmutable('2030-09-10 12:00:00')
        );

        $this->expectException(
            \InvalidArgumentException::class
        );

        $this->expectExceptionMessage('La date de début doit être avant la date de fin.');

        $service->creer($dto);
    }

    public function test_creation_echoue_si_la_duree_depasse_4_heures(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 10:00:00'),
            new \DateTimeImmutable('2030-09-10 15:00:00')
        );

        $this->expectException(
            \InvalidArgumentException::class
        );

        $this->expectExceptionMessage('Une réservation ne peut pas dépasser quatre heures.');

        $service->creer($dto);
    }

    public function test_creation_echoue_si_la_date_est_dans_le_passe(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2020-09-10 10:00:00'),
            new \DateTimeImmutable('2020-09-10 12:00:00')
        );

        $this->expectException(
            \InvalidArgumentException::class
        );

        $this->expectExceptionMessage('La réservation doit commencer dans le futur.');

        $service->creer($dto);
    }

    public function test_creation_echoue_en_cas_de_conflit(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 11:00:00'),
            new \DateTimeImmutable('2030-09-10 13:00:00')
        );

        $this->expectException(
            \App\Exception\SalleIndisponibleException::class
        );

        $this->expectExceptionMessage('La salle est indisponible pendant cette période.');

        $service->creer($dto);
    }

    public function test_creation_reussit_si_les_creneaux_sont_voisins(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 12:00:00'),
            new \DateTimeImmutable('2030-09-10 14:00:00')
        );

        $reservation = $service->creer($dto);

        $this->assertInstanceOf(
            Reservation::class,
            $reservation
        );
    }

    public function test_creation_reussit_pour_une_duree_de_4_heures_exactement(): void
    {
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            new FakeReservationRepository(),
            new FakeReservationFactory()
        );

        $dto = new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 14:00:00'),
            new \DateTimeImmutable('2030-09-10 18:00:00')
        );

        $this->assertSame('confirmée', $service->creer($dto)->statut);
    }

    public function test_la_verification_et_l_enregistrement_se_font_sous_verrou(): void
    {
        $repository = new FakeReservationRepository();
        $service = new CreerReservationService(
            new FakeSalleRepository(),
            $repository,
            new FakeReservationFactory()
        );

        $service->creer(new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable('2030-09-10 14:00:00'),
            new \DateTimeImmutable('2030-09-10 16:00:00')
        ));

        $this->assertSame(
            ['verrou', 'verification', 'enregistrement', 'fin'],
            $repository->journal
        );
    }

    /** @return array<string, array{string, string, ?string}> */
    public static function creneaux(): array
    {
        $horaires = 'Les salles sont ouvertes de 8 h à 20 h.';
        $duree = 'Une réservation doit durer au moins 30 minutes.';

        return [
            'dès l\'ouverture' => ['2030-09-11 08:00', '2030-09-11 09:00', null],
            'jusqu\'à la fermeture' => ['2030-09-11 16:00', '2030-09-11 20:00', null],
            '30 minutes exactement' => ['2030-09-11 14:00', '2030-09-11 14:30', null],
            'avant l\'ouverture' => ['2030-09-11 07:59', '2030-09-11 09:00', $horaires],
            'après la fermeture' => ['2030-09-11 19:00', '2030-09-11 20:01', $horaires],
            'en pleine nuit' => ['2030-09-11 01:35', '2030-09-11 02:35', $horaires],
            'passe minuit' => ['2030-09-11 22:00', '2030-09-12 01:00', $horaires],
            'une minute' => ['2030-09-11 14:00', '2030-09-11 14:01', $duree],
            '29 minutes' => ['2030-09-11 14:00', '2030-09-11 14:29', $duree],
        ];
    }

    #[DataProvider('creneaux')]
    public function test_horaires_et_duree_minimale(string $debut, string $fin, ?string $erreur): void
    {
        $repository = new FakeReservationRepository();
        $service = new CreerReservationService(new FakeSalleRepository(), $repository, new FakeReservationFactory());

        if ($erreur !== null) {
            $this->expectException(\InvalidArgumentException::class);
            $this->expectExceptionMessage($erreur);
        }

        $service->creer(new CreerReservationDTO(
            2,
            'Ablaye Sarr',
            'ablaye@example.com',
            'Cours de PHP',
            new \DateTimeImmutable($debut),
            new \DateTimeImmutable($fin)
        ));

        $this->assertContains('enregistrement', $repository->journal);
    }
}

<?php

namespace App\Controller;

use App\DTO\PageResultat;
use App\Repository\SalleRepositoryInterface;
use App\Response\ResponseStrategyInterface;
use App\Service\ImageSalleService;

class CatalogueController
{
    private const PAR_PAGE = 9;

    public function __construct(
        private SalleRepositoryInterface $salleRepository,
        private ResponseStrategyInterface $responseStrategy,
        private ImageSalleService $imageService
    ) {
    }

    public function index(): void
    {
        $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
        $q = trim((string) ($_GET['q'] ?? ''));
        $type = trim((string) ($_GET['type'] ?? ''));
        $batiment = trim((string) ($_GET['batiment'] ?? ''));
        $capaciteMin = filter_var($_GET['capacite_min'] ?? null, FILTER_VALIDATE_INT);
        $capaciteMin = is_int($capaciteMin) && $capaciteMin > 0 ? $capaciteMin : null;

        $salles = array_values(array_filter(
            $this->salleRepository->findAll(),
            static fn ($salle): bool => (bool) $salle->active
        ));

        $types = array_values(array_unique(array_map(static fn ($s): string => (string) $s->type, $salles)));
        sort($types);
        $batiments = array_values(array_unique(array_map(static fn ($s): string => (string) $s->batiment, $salles)));
        sort($batiments, SORT_NATURAL | SORT_FLAG_CASE);

        $filtered = array_values(array_filter($salles, static function ($salle) use ($q, $type, $batiment, $capaciteMin): bool {
            if ($q !== '') {
                $hay = mb_strtolower($salle->nom . ' ' . $salle->batiment . ' ' . $salle->type);
                if (!str_contains($hay, mb_strtolower($q))) {
                    return false;
                }
            }
            if ($type !== '' && (string) $salle->type !== $type) {
                return false;
            }
            if ($batiment !== '' && (string) $salle->batiment !== $batiment) {
                return false;
            }
            if ($capaciteMin !== null && (int) $salle->capacite < $capaciteMin) {
                return false;
            }
            return true;
        }));

        usort($filtered, static function ($a, $b): int {
            return [(string) $a->batiment, (string) $a->nom] <=> [(string) $b->batiment, (string) $b->nom];
        });

        $total = count($filtered);
        $page = PageResultat::borner($page, $total, self::PAR_PAGE);
        $elements = array_slice($filtered, ($page - 1) * self::PAR_PAGE, self::PAR_PAGE);

        echo $this->responseStrategy->render('catalogue/index', [
            'pagination' => new PageResultat($elements, $total, $page, self::PAR_PAGE),
            'types' => $types,
            'batiments' => $batiments,
            'filtres' => [
                'q' => $q,
                'type' => $type,
                'batiment' => $batiment,
                'capacite_min' => $capaciteMin,
            ],
            'totalActives' => count($salles),
            'imageService' => $this->imageService,
        ]);
    }
}

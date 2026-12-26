<?php

namespace Tests\Unit;

use App\DTO\PageResultat;
use App\Model\Salle;
use App\Repository\SalleRepositoryInterface;

class FakeSalleRepository implements SalleRepositoryInterface
{
    public function findAll(): array
    {
        return [];
    }

    public function paginate(int $page, int $parPage): PageResultat
    {
        return new PageResultat([], 0, $page, $parPage);
    }

    public function findById(int $id): ?Salle
    {
        // 2 : salle active, 5 : salle inactive, autre : salle inexistante.
        if (!in_array($id, [2, 5], true)) {
            return null;
        }

        $salle = new Salle();
        $salle->id = $id;
        $salle->active = $id === 2;

        return $salle;
    }

    public function save(Salle $salle): Salle
    {
        return $salle;
    }
}

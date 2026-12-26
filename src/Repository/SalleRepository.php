<?php

namespace App\Repository;

use App\DTO\PageResultat;
use App\Model\Salle;

class SalleRepository implements SalleRepositoryInterface
{
    public function findAll(): array
    {
        return Salle::query()->orderBy('nom')->get()->all();
    }

    public function paginate(int $page, int $parPage): PageResultat
    {
        $query = Salle::query()->orderBy('nom')->orderBy('id');

        $total = $query->count();
        $page = PageResultat::borner($page, $total, $parPage);

        return new PageResultat(
            $query->forPage($page, $parPage)->get()->all(),
            $total,
            $page,
            $parPage
        );
    }

    public function findById(int $id): ?Salle
    {
        return Salle::find($id);
    }

    public function save(Salle $salle): Salle
    {
        $salle->save();

        return $salle;
    }
}

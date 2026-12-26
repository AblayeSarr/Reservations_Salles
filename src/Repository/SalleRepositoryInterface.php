<?php

namespace App\Repository;

use App\DTO\PageResultat;
use App\Model\Salle;

interface SalleRepositoryInterface
{
    public function findAll(): array;

    public function paginate(int $page, int $parPage): PageResultat;

    public function findById(int $id): ?Salle;

    public function save(Salle $salle): Salle;
}

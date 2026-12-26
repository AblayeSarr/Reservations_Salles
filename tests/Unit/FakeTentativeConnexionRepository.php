<?php

namespace Tests\Unit;

use App\Repository\TentativeConnexionRepositoryInterface;

class FakeTentativeConnexionRepository implements TentativeConnexionRepositoryInterface
{
    /** @var array<string, int> */
    public array $nombres = [];

    public function compter(string $cle, int $maximum, int $dureeSecondes, int $maintenant): int
    {
        if (($this->nombres[$cle] ?? 0) >= $maximum) {
            return $dureeSecondes;
        }

        $this->nombres[$cle] = ($this->nombres[$cle] ?? 0) + 1;

        return 0;
    }

    public function effacer(string $cle): void
    {
        unset($this->nombres[$cle]);
    }
}

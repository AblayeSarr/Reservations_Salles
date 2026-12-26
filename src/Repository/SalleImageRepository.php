<?php

namespace App\Repository;

use App\Model\SalleImage;

class SalleImageRepository
{
    /**
     * @return array<int, SalleImage>
     */
    public function findBySalleId(int $salleId): array
    {
        return SalleImage::query()
            ->where('salle_id', $salleId)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->all();
    }

    /**
     * @param list<string> $chemins
     */
    public function remplacerPourSalle(int $salleId, array $chemins): void
    {
        SalleImage::query()->where('salle_id', $salleId)->delete();

        $position = 1;
        foreach ($chemins as $chemin) {
            $chemin = trim((string) $chemin);
            if ($chemin === '') {
                continue;
            }
            SalleImage::query()->create([
                'salle_id' => $salleId,
                'chemin' => $chemin,
                'position' => $position++,
            ]);
        }
    }

    /**
     * @param list<string> $chemins
     */
    public function ajouterPourSalle(int $salleId, array $chemins, int $positionDepart = 1): void
    {
        $position = $positionDepart;
        foreach ($chemins as $chemin) {
            $chemin = trim((string) $chemin);
            if ($chemin === '') {
                continue;
            }
            SalleImage::query()->create([
                'salle_id' => $salleId,
                'chemin' => $chemin,
                'position' => $position++,
            ]);
        }
    }

    public function supprimerPourSalle(int $salleId): void
    {
        SalleImage::query()->where('salle_id', $salleId)->delete();
    }
}

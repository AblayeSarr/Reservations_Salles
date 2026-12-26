<?php

namespace App\DTO;

/** Une page de résultats, avec de quoi construire la navigation. */
final class PageResultat
{
    public readonly int $page;
    public readonly int $nombrePages;

    public function __construct(
        public readonly array $elements,
        public readonly int $total,
        int $page,
        int $parPage
    ) {
        $this->nombrePages = self::compterPages($total, $parPage);
        $this->page = self::borner($page, $total, $parPage);
    }

    /** Ramène un numéro de page demandé entre 1 et la dernière page. */
    public static function borner(int $page, int $total, int $parPage): int
    {
        return max(1, min($page, self::compterPages($total, $parPage)));
    }

    private static function compterPages(int $total, int $parPage): int
    {
        return max(1, (int) ceil($total / $parPage));
    }
}

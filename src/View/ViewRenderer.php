<?php

declare(strict_types=1);

namespace App\View;

final class ViewRenderer
{
    public function __construct(
        private string $templatesPath
    ) {
    }

    public function render(string $view, array $data = []): string
    {
        $niveau = ob_get_level();

        ob_start();

        try {
            $this->inclure($this->templatesPath . '/' . $view . '.php', $data);

            return (string) ob_get_clean();
        } catch (\Throwable $exception) {
            // Évite d'envoyer une page à moitié rendue avant la page d'erreur.
            while (ob_get_level() > $niveau) {
                ob_end_clean();
            }

            throw $exception;
        }
    }

    private function inclure(string $__fichier, array $__data): void
    {
        extract($__data, EXTR_SKIP);

        require $__fichier;
    }
}

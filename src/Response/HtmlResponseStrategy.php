<?php

declare(strict_types=1);

namespace App\Response;

use App\Security\Authentification;
use App\Security\Csrf;
use App\View\ViewRenderer;

class HtmlResponseStrategy implements ResponseStrategyInterface
{
    public function __construct(
        private ViewRenderer $viewRenderer,
        private Csrf $csrf,
        private Authentification $authentification
    ) {
    }

    public function render(string $view, array $data = []): string
    {
        // Données communes à toutes les pages.
        return $this->viewRenderer->render($view, $data + [
            'csrf' => $this->csrf->jeton(),
            'profil' => $this->authentification->profil(),
        ]);
    }
}

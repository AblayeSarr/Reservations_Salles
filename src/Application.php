<?php

namespace App;

use App\Exception\AccesRefuseException;
use App\Exception\AuthentificationRequiseException;
use App\Exception\FormulaireExpireException;
use App\Exception\ReservationIntrouvableException;
use App\Middleware\MiddlewareInterface;
use App\Response\ResponseStrategyInterface;
use App\Security\RedirectionInterne;
use FastRoute\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

class Application
{
    /**
     * $capsule n'est pas utilisé ici : le recevoir garantit qu'Eloquent est
     * démarré avant l'exécution du premier contrôleur.
     *
     * @param MiddlewareInterface[] $middlewares exécutés dans l'ordre avant l'action
     */
    public function __construct(
        private Dispatcher $dispatcher,
        private \Closure $controllerResolver,
        private Capsule $capsule,
        private ResponseStrategyInterface $responseStrategy,
        private array $middlewares = [],
        private bool $debug = false
    ) {
    }

    public function run(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $routeInfo = $this->dispatcher->dispatch(
            $_SERVER['REQUEST_METHOD'],
            rawurldecode(is_string($uri) ? $uri : '/')
        );

        switch ($routeInfo[0]) {
            case Dispatcher::NOT_FOUND:
                $this->renderError(404, [
                    'message' => 'La page demandée est introuvable.',
                ]);
                break;

            case Dispatcher::METHOD_NOT_ALLOWED:
                $allowed = implode(', ', $routeInfo[1]);

                header('Allow: ' . $allowed);

                $this->renderError(405, ['allowed' => $allowed]);
                break;

            case Dispatcher::FOUND:
                $this->execute($routeInfo[1], $routeInfo[2]);
                break;
        }
    }

    /**
     * @param array{0: class-string, 1: string} $handler
     * @param array<string, string> $vars
     */
    private function execute(array $handler, array $vars): void
    {
        [$controllerClass, $method] = $handler;

        try {
            foreach ($this->middlewares as $middleware) {
                $middleware->verifier($_SERVER['REQUEST_METHOD'], $handler);
            }

            $controller = ($this->controllerResolver)($controllerClass);

            // Les seuls paramètres de route sont des identifiants (\d+).
            $controller->$method(...array_map('intval', array_values($vars)));
        } catch (AuthentificationRequiseException $exception) {
            // Après connexion, on revient à la page demandée (pas à un POST).
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $_SESSION['apres_connexion'] = $_SERVER['REQUEST_URI'];
            }

            $_SESSION['error'] = $exception->getMessage();

            header('Location: /connexion');
        } catch (FormulaireExpireException $exception) {
            // Rien n'a été exécuté : on rouvre le formulaire avec un nouveau jeton.
            $_SESSION['error'] = $exception->getMessage();

            header('Location: ' . $this->pageDuFormulaire(), true, 303);
        } catch (AccesRefuseException $exception) {
            $this->renderError(403, ['message' => $exception->getMessage()]);
        } catch (ReservationIntrouvableException $exception) {
            $this->renderError(404, ['message' => $exception->getMessage()]);
        } catch (\Throwable $exception) {
            error_log((string) $exception);

            $this->renderError(500, [
                'message' => $this->debug
                    ? $exception->getMessage()
                    : 'Une erreur interne est survenue. Veuillez réessayer plus tard.',
            ]);
        }
    }

    /** Page d'où vient le formulaire, à condition qu'elle existe sur ce site. */
    private function pageDuFormulaire(): string
    {
        foreach ([$_SERVER['HTTP_REFERER'] ?? '', $_SERVER['REQUEST_URI']] as $url) {
            $page = RedirectionInterne::nettoyer((string) $url, '');
            $chemin = rawurldecode((string) parse_url($page, PHP_URL_PATH));

            if ($page !== '' && $this->dispatcher->dispatch('GET', $chemin)[0] === Dispatcher::FOUND) {
                return $page;
            }
        }

        return '/';
    }

    private function renderError(int $status, array $data): void
    {
        http_response_code($status);

        echo $this->responseStrategy->render('error/' . $status, $data);
    }
}

<?php

namespace src\adapters;

use RuntimeException;
use src\ports\Router as RouterContract;

final class Router implements RouterContract
{
    private ?string $currentRoute = null;

    private const ROUTES = [
        '/'                 => [\src\controllers\Welcome::class, 'index'],
        '/auth'            => [\src\controllers\Auth::class, 'index'],
        '/login'            => [\src\controllers\Auth::class, 'login'],
        '/logout'             => [\src\controllers\Auth::class, 'logout'],
        '/okta_callback'    => [\src\controllers\Auth::class, 'callbackLogin'],
        '/welcome'          => [\src\controllers\Welcome::class, 'index'],
    ];

    public function toAuth()
    {
        header('Location: /auth');
        exit;
    }

    public function toHome()
    {
        header('Location: /welcome');
        exit;
    }

    public function to(string $route)
    {
        if (!isset(self::ROUTES[$route])) {
            throw new RuntimeException('Rota inválida', 404);
        }

        $this->currentRoute = $route;

        $class = self::ROUTES[$route][0];
        $method = self::ROUTES[$route][1];

        (new $class)->{$method}();
    }

    public function getCurrentRoute()
    {
        return $this->currentRoute;
    }
}
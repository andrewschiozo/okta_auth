<?php

namespace src;

use src\ports\AuthIDP;
use src\ports\Router;

class App
{
    private static ?AuthIDP $authIDP = null;
    private static ?Router $router = null;
    private static ?self $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance) {
            return self::$instance;
        }

        self::$instance = new self();
        return self::$instance;
    }

    public static function use(mixed $resource){
        if ($resource instanceof AuthIDP) {
            self::getInstance()::$authIDP = $resource;
            return;
        }

        if ($resource instanceof Router) {
            self::getInstance()::$router = $resource;
            return;
        }
    }

    public static function router(): ?Router
    {
        return self::getInstance()::$router;
    }

    public static function idp(): ?AuthIDP
    {
        return self::getInstance()::$authIDP;
    }
}
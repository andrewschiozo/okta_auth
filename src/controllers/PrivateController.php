<?php

namespace src\controllers;

use src\App;

class PrivateController extends Controller
{
    public function __construct()
    {
        if (empty($_SESSION['usuario_logado'])) {
            App::router()->toAuth();
        }
    }
}
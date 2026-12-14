<?php

namespace src\controllers;

use src\dtos\UserDTO;
use src\util\View;

class Welcome extends PrivateController
{
    public function index()
    {
        /**
         * @var UserDTO
         */
        $user = $_SESSION['user'];

        $name = $user?->name ?? 'Erro';

        $dumpSession = print_r($_SESSION, true);

        View::render(
            <<<HTML
                <p>Usuário autenticado: <strong>{$name}</strong></p>
                <p>Seus dados de sessão:</p>
                <pre>{$dumpSession}</pre>
                <a href="/logout">Sair</a>
            HTML
        );
    }
}
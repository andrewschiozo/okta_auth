<?php

namespace src\controllers;

class Welcome extends PrivateController
{
    public function index()
    {
        $name = $_SESSION['usuario_nome'] ?? 'Erro';
        $dumpSession = var_export($_SESSION, true);
        echo <<<HTML
            <p>Usuário autenticado: <strong>{$name}</strong></p>
            <p>Seus dados de sessão:</p>
            <pre>{$dumpSession}</pre>
            <a href="/logout">Sair</a>
        HTML;
    }
}
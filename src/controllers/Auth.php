<?php

namespace src\controllers;

use RuntimeException;
use src\App;
use src\util\View;

class Auth
{
    public function index()
    {
        View::render(
            <<<HTML
                <p>Autenticação com o Okta Verify</p>
                <a href="/login">Entrar com Okta</a>
            HTML
        );
    }

    public function login()
    {
        App::idp()->login();
    }

    public function logout()
    {
        $oktaIdToken = $_SESSION['okta_id_token'] ?? null;
        $_SESSION = [];

        if ($oktaIdToken) {
            App::idp()->logout($oktaIdToken);
            return;
        }

        App::router()->toAuth();
    }

    public function callbackLogin()
    {
        if (!isset($_GET['code'])) {
            throw new RuntimeException('Não foi possível autenticar com o Okta');
        }

        $userInfo = App::idp()->getUserInfo();

        session_regenerate_id(true);
        $_SESSION['usuario_logado'] = true;
        $_SESSION['user']  = $userInfo;

        App::router()->toHome();
    }
}
<?php

namespace src\controllers;

use RuntimeException;
use src\App;

class Auth
{
    public function index()
    {
        echo <<<HTML
            <p>Autenticação com o Okta Verify</p>
            <a href="/login">Entrar com Okta</a>
        HTML;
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

        // Troca o código pelo token e valida tudo
        $userInfo = App::idp()->getUserInfo();

        session_regenerate_id(true);
        $_SESSION['usuario_logado'] = true;
        $_SESSION['usuario_nome']   = $userInfo->name;
        $_SESSION['usuario_email']  = $userInfo->email;
        $_SESSION['okta_id_token']  = $userInfo->idToken;
        $_SESSION['okta_access_token']  = $userInfo->accessToken;
        $_SESSION['user']  = $userInfo;

        App::router()->toHome();
    }
}
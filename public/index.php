<?php

require_once '../vendor/autoload.php';

session_start();

use src\App;
use src\adapters\OktaIDP;
use src\adapters\Router;

define('DS', DIRECTORY_SEPARATOR);

$envFile = __DIR__ . DS . '..' . DS . '.env';
define('ENV', parse_ini_file(
    $envFile,
    false,
    INI_SCANNER_RAW));

if (ENV === false) {
    throw new RuntimeException('Arquivo .env não definido', 500);
}

try {
    $idp = new OktaIDP([
        'issuer' => ENV['OKTA_ISSUER'],
        'clientID' => ENV['OKTA_CLIENT_ID'],
        'clientSecret' => ENV['OKTA_CLIENT_SECRET'],
        'redirectURI' => ENV['OKTA_REDIRECT_URI'],
        'postLogoutURI' => ENV['OKTA_POST_LOGOUT_URI'],
    ]);

    App::use($idp);
    App::use(new Router());

    App::router()->to(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
} catch (Throwable $th) {
    echo <<<HTML
        <p>Erro {$th->getCode()}: {$th->getMessage()}</p>
        <a href="/welcome">Ir para página principal</a>
    HTML;
}
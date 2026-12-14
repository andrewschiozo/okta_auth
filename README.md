# POC - Integração com Okta Auth Verify

## Propósito

Implementar a autenticação usando o [Okta](https://www.okta.com/pt-br/).

## Como funciona

O usuário é redirecionado para a página do Okta para a autenticação. Após o sucesso na autenticação, o usuário é redirecionado novamente para a a aplicação.

Os dados do usuário ficam armazenados em sessão (`$_SESSION`). É possível usar um token JWT, o prórpio OpenID fornece isso, só não foi desenvolvido aqui.

O logout apaga a sessão na aplicação e 

## Como começar

Se já tem o aplicativo configurado no Okta developer, vá para [Como configurar](#como-configurar), senão leia o arquivo [Como criar o app Okta](/como-criar-app-okta.md).

## Como configurar

1. Clone o projeto
2. Copie o `.env.example` para `.env` e prencha com as configurações obtidas na criaçãodo APP na Okta.
3. Inicie o servidor embutido do PHP

    `php -S localhost:8080 -t public`

    A porta deve ser a mesma configurada no `.env` e também na aplicação criada no Okta (por conta das urls de callback e logout).
4. Acesse no navegador [localhost:8080](http://localhost:8080/)
5. Clique no botão/link para autenticar com o Okta.

Após a autenticação, você deverá ser redirecionado para o path `/welcome` e os dados do usuário autenticado serão exibidos.

## Observações

A partir do PHP 8.5, a função `curl_close()` foi descontinuada.

Para evitar erro de _deprecated_, considere comentar a chamada do método que deve estar em `vendor\jumbojett\openid-connect-php\src\OpenIDConnectClient.php:1440` ou substituir pelo bloco:

```php
if (PHP_VERSION_ID < 80000) {
    curl_close($ch);
}
```
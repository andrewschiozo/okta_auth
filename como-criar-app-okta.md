# Passo a passo para criar um WebApp para autenticar com o Okta

## Criando a conta

1. Acesse a url `https://developer.okta.com/code/`
2. Clique no botão "Sign up", no canto superior direito
3. Preencha o formulário (exige e-mail corporativo)
4. Ative a conta
5. Configure a autenticação em 2 etapas com o Okta app

## Criar o aplicativo no Okta

1. Faça login
2. Acesse o menu Applications and Resources -> Applications
3. Clique no botão "Create App Integration"
4. Escolha o método de Sign-In "OIDC - Open ID Connect" e clique em "Next"
5. Escolha o tipo de aplicação "Web Application" e clique em "Next"
6. Escolha um nome para  aplicação
7. Em Client definition, escolha "Use Okta-generated client ID"
8. Em Proof of possession, deixe desmarcado
9. Em Grant type, deixe marcado apenas "Authorization Code"
10. Preencha Sign-in redirect URIs e Sign-out redirect URIs (o Okta vai usar como callback para login e logout)
11. Clique em Save
12. Salve o Client ID e Client Secret gerado

## Obter o Issuer

1. Pegue o domínio que está na barra de endereços do seu navegador agora, removendo a parte -admin (se houver).
2. Abra uma nova aba no navegador e cole:
    - https://SEU-DOMINIO-OKTA/.well-known/openid-configuration
    - Meu exemplo: https://integrator-9628452.okta.com/.well-known/openid-configuration
3. O json retornado na url contém o issuer.
4. No meu exemplo: https://integrator-9628452.okta.com



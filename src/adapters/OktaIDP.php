<?php

namespace src\adapters;

use Jumbojett\OpenIDConnectClient;
use src\dtos\OktaAuthDTO;
use src\dtos\UserDTO;
use src\ports\AuthIDP;

class OktaIDP implements AuthIDP
{
    private OktaAuthDTO $config;
    private OpenIDConnectClient $provider;
    private ?UserDTO $userInfo = null;

    public function __construct(array $params = [])
    {
        $this->config = OktaAuthDTO::fromArray($params);

        $this->provider = new OpenIDConnectClient(
            $this->config->issuer,
            $this->config->clientID,
            $this->config->clientSecret
        );

        $this->provider->setRedirectURL($this->config->redirectURI);
        $this->provider->addScope($this->config->scopes);
    }

    public function login()
    {
        $this->provider->authenticate();
    }

    public function logout(string $token)
    {
        $this->provider->signOut($token, $this->config->postLogoutURI);
    }

    public function getUserInfo(): UserDTO
    {
        if ($this->userInfo) {
            return $this->userInfo;
        }

        $this->provider->authenticate();

        $oktaUser = $this->provider->requestUserInfo();
        $oktaToken = $this->provider->getAccessToken();

        $this->userInfo = new UserDTO(
            username: $oktaUser->preferred_username,
            name: $oktaUser->name,
            email: $oktaUser->email,
            idToken: $this->provider->getIdToken(),
            accessToken: $this->provider->getAccessToken(),
        );

        return $this->userInfo;
    }
}
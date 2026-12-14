<?php

namespace src\dtos;

use InvalidArgumentException;

final readonly class OktaAuthDTO
{
    public function __construct(
        public ?string $issuer,
        public ?string $clientID,
        public ?string $clientSecret,
        public ?string $redirectURI,
        public ?string $postLogoutURI,
        public ?array $scopes = ['profile', 'email']
    ) { }

    public function addScopes(string $scope)
    {
        if (in_array($scope, $this->scopes, true)) {
            return;
        }
        $this->scopes[] = $scope;
    }

    public static function fromArray(array $data): self
    {
        if (
            empty($data['issuer']) ||
            empty($data['clientID']) ||
            empty($data['clientSecret']) ||
            empty($data['redirectURI']) ||
            empty($data['postLogoutURI'])
        ) {
            throw new InvalidArgumentException('Issuer, Client ID, Client Secret, Redirect URI e Post Logout URI obrigatório');
        }

        return new self(
            issuer: $data['issuer'],
            clientID: $data['clientID'],
            clientSecret: $data['clientSecret'],
            redirectURI: $data['redirectURI'],
            postLogoutURI: $data['postLogoutURI'],
        );
    }
}

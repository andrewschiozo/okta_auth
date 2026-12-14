<?php

namespace src\dtos;

use InvalidArgumentException;

final readonly class UserDTO
{
    public function __construct(
        public string $username,
        public string $name,
        public ?string $email,
        public ?string $idToken, //somente para o logout
        public ?string $accessToken,
    ) {}

    public function fromArray(array $data): self
    {
        return new self(
            username: $data['username'] ?? throw new InvalidArgumentException('Username obrigatório'),
            name: $data['name'] ?? throw new InvalidArgumentException('Nome obrigatório'),
            email: $data['email'] ?? null,
            idToken: $data['idToken'] ?? null,
            accessToken: $data['accessToken'] ?? null,
        );
    }
}
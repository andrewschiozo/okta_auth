<?php

namespace src\ports;

use src\dtos\UserDTO;

interface AuthIDP
{
    public function __construct(array $params = []);

    public function login();
    public function logout(string $token);
    public function getUserInfo(): UserDTO;
}
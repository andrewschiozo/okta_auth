<?php

namespace src\ports;

interface Router
{
    public function toAuth();
    public function toHome();
    public function to(string $uri);
    public function getCurrentRoute();
}
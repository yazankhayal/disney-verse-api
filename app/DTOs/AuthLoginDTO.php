<?php
namespace App\DTOs;

class AuthLoginDTO
{
    public function __construct(
        public string $email,
        public string $password
    ) {}
}

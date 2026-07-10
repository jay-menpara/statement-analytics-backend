<?php

namespace App\DTOs;

readonly class LoginDTO
{
    public function __construct(
        public string $email,
        public string $password,
        public string $deviceName = 'api',
    ) {}

    public static function fromRequest(array $validated): self
    {
        return new self(
            email:      $validated['email'],
            password:   $validated['password'],
            deviceName: $validated['device_name'] ?? 'api',
        );
    }
}

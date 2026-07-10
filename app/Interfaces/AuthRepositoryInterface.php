<?php

namespace App\Interfaces;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Models\User;

interface AuthRepositoryInterface
{
    public function createUser(RegisterDTO $dto): User;

    public function findByEmail(string $email): ?User;

    public function createToken(User $user, string $deviceName = 'api'): string;

    public function revokeCurrentToken(User $user): void;
}

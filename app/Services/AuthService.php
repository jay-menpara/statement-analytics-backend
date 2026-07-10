<?php

namespace App\Services;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly AuthRepositoryInterface $authRepository,
    ) {}

    /**
     * Register a new user and return an API token.
     *
     * @return array{user: User, token: string}
     */
    public function register(RegisterDTO $dto): array
    {
        $user  = $this->authRepository->createUser($dto);
        $token = $this->authRepository->createToken($user, 'api');

        return compact('user', 'token');
    }

    /**
     * Authenticate credentials and return an API token.
     *
     * @return array{user: User, token: string}
     * @throws ValidationException
     */
    public function login(LoginDTO $dto): array
    {
        $user = $this->authRepository->findByEmail($dto->email);

        if (! $user || ! Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Revoke all previous tokens for clean session management
        $user->tokens()->delete();

        $token = $this->authRepository->createToken($user, $dto->deviceName);

        return compact('user', 'token');
    }

    /**
     * Revoke the current access token (logout).
     */
    public function logout(User $user): void
    {
        $this->authRepository->revokeCurrentToken($user);
    }
}

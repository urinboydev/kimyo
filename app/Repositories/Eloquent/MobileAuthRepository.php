<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\MobileAuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MobileAuthRepository implements MobileAuthRepositoryInterface
{
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user',
        ]);

        $token = $user->createToken('mobile-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function login(array $credentials): ?array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return null;
        }

        // Admin panelga kirish taqiqlangan
        if ($user->role === 'admin') {
            return null;
        }

        $token = $user->createToken('mobile-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function logout(): bool
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user) {
            $user->currentAccessToken()->delete();
            return true;
        }

        return false;
    }

    public function getMe(): mixed
    {
        return Auth::user();
    }

    public function updateProfile(array $data): User
    {
        /** @var User $user */
        $user = Auth::user();

        foreach (['phone', 'school_name', 'grade'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        $user->fill($data);
        $user->save();

        return $user->refresh();
    }
}

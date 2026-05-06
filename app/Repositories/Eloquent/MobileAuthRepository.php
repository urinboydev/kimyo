<?php

namespace App\Repositories\Eloquent;

use App\Models\School;
use App\Models\User;
use App\Repositories\Interfaces\MobileAuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MobileAuthRepository implements MobileAuthRepositoryInterface
{
    public function register(array $data): array
    {
        // Auto-find or create school by district + number
        $schoolId = null;
        if (! empty($data['district']) && ! empty($data['school_number'])) {
            $num      = (int) $data['school_number'];
            $district = trim($data['district']);

            $school = School::firstOrCreate(
                ['short_name' => $num . '-maktab', 'city' => $district],
                [
                    'name'      => $num . "-sonli umumta'lim maktabi",
                    'region'    => "Qoraqalpog'iston Respublikasi",
                    'is_active' => true,
                ]
            );
            $schoolId = $school->id;
        }

        $user = User::create([
            'name'      => $data['name'],
            'phone'     => $data['phone'],
            'password'  => Hash::make($data['password']),
            'role'      => 'user',
            'school_id' => $schoolId,
        ]);

        $token = $user->createToken('mobile-token')->plainTextToken;

        return ['user' => $user->load('school'), 'token' => $token];
    }

    public function login(array $credentials): ?array
    {
        $login = $credentials['login'];

        $user = User::where('email', $login)
            ->orWhere('phone', $login)
            ->orWhere('username', $login)
            ->first();

        if (!$user || !Hash::check($credentials['password'] ?? '', $user->password)) {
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
        $u = Auth::user();

        return $u ? $u->loadMissing('school') : null;
    }

    public function updateProfile(array $data): User
    {
        /** @var User $user */
        $user = Auth::user();

        foreach (['phone', 'school_name', 'grade', 'school_id'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        $user->fill($data);
        $user->save();

        return $user->refresh()->load('school');
    }
}

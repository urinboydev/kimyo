<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\MobileAuthRepositoryInterface;
use App\Support\KarakalpakDistricts;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Mobile Auth', description: "Mobil ilova uchun ro'yxatdan o'tish va kirish")]
class MobileAuthController extends Controller
{
    public function __construct(
        protected MobileAuthRepositoryInterface $mobileAuthRepository
    ) {}

    #[OA\Post(
        path: '/api/v1/mobile/auth/register',
        summary: "Ro'yxatdan o'tish",
        description: "Yangi mobil foydalanuvchi yaratish. Role avtomatik 'user' belgilanadi.",
        tags: ['Mobile Auth']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email', 'password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'name',                  type: 'string',  example: 'Ali Valiyev'),
                new OA\Property(property: 'email',                 type: 'string',  format: 'email', example: 'ali@example.com'),
                new OA\Property(property: 'password',              type: 'string',  format: 'password', example: 'secret123'),
                new OA\Property(property: 'password_confirmation', type: 'string',  format: 'password', example: 'secret123'),
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: "Muvaffaqiyatli ro'yxatdan o'tildi",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'user', type: 'object', properties: [
                        new OA\Property(property: 'id',    type: 'integer', example: 5),
                        new OA\Property(property: 'name',  type: 'string',  example: 'Ali Valiyev'),
                        new OA\Property(property: 'email', type: 'string',  example: 'ali@example.com'),
                        new OA\Property(property: 'role',  type: 'string',  example: 'user'),
                    ]),
                    new OA\Property(property: 'token', type: 'string', example: '1|abc123...'),
                ]),
            ]
        )
    )]
    #[OA\Response(
        response: 400,
        description: 'Validation xatosi',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'fail'),
                new OA\Property(property: 'data',   type: 'object', properties: [
                    new OA\Property(property: 'email', type: 'array', items: new OA\Items(type: 'string', example: 'The email has already been taken.')),
                ]),
            ]
        )
    )]
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:32|unique:users,phone',
            'district'       => ['nullable', 'string', 'max:120', Rule::in(KarakalpakDistricts::NAMES)],
            'school_number'  => 'nullable|integer|min:1|max:100',
            'password'       => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'fail',
                'data'   => $validator->errors(),
            ], 400);
        }

        $result = $this->mobileAuthRepository->register($validator->validated());

        return response()->json([
            'status' => 'success',
            'data'   => [
                'user'  => $result['user'],
                'token' => $result['token'],
            ],
        ], 201);
    }

    #[OA\Post(
        path: '/api/v1/mobile/auth/login',
        summary: 'Kirish (mobil foydalanuvchi)',
        description: "Mobil foydalanuvchi uchun login. Admin roli bilan kirish taqiqlangan.",
        tags: ['Mobile Auth']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email',    type: 'string', format: 'email',    example: 'ali@example.com'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'secret123'),
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Muvaffaqiyatli kirildi',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'user', type: 'object', properties: [
                        new OA\Property(property: 'id',    type: 'integer', example: 5),
                        new OA\Property(property: 'name',  type: 'string',  example: 'Ali Valiyev'),
                        new OA\Property(property: 'email', type: 'string',  example: 'ali@example.com'),
                        new OA\Property(property: 'role',  type: 'string',  example: 'user'),
                    ]),
                    new OA\Property(property: 'token', type: 'string', example: '1|abc123...'),
                ]),
            ]
        )
    )]
    #[OA\Response(
        response: 400,
        description: 'Validation xatosi',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'fail'),
                new OA\Property(property: 'data',   type: 'object'),
            ]
        )
    )]
    #[OA\Response(
        response: 401,
        description: "Email yoki parol noto'g'ri",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'fail'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'message', type: 'string', example: "Email yoki parol noto'g'ri"),
                ]),
            ]
        )
    )]
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'fail',
                'data'   => $validator->errors(),
            ], 400);
        }

        $result = $this->mobileAuthRepository->login($request->only('login', 'password'));

        if (!$result) {
            return response()->json([
                'status' => 'fail',
                'data'   => ['message' => "Login yoki parol noto'g'ri"],
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'user'  => $result['user'],
                'token' => $result['token'],
            ],
        ], 200);
    }

    #[OA\Post(
        path: '/api/v1/mobile/auth/logout',
        summary: 'Chiqish',
        description: 'Joriy access token-ni o\'chiradi.',
        tags: ['Mobile Auth'],
        security: [['sanctum' => []]]
    )]
    #[OA\Response(
        response: 200,
        description: 'Muvaffaqiyatli chiqildi',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data',   type: 'null',   example: null),
            ]
        )
    )]
    #[OA\Response(
        response: 401,
        description: 'Autentifikatsiya talab qilinadi',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status',  type: 'string', example: 'error'),
                new OA\Property(property: 'message', type: 'string', example: 'Unauthenticated.'),
            ]
        )
    )]
    public function logout(): JsonResponse
    {
        $this->mobileAuthRepository->logout();

        return response()->json([
            'status' => 'success',
            'data'   => null,
        ], 200);
    }

    #[OA\Get(
        path: '/api/v1/mobile/auth/me',
        summary: 'Joriy foydalanuvchi',
        description: "Token orqali autentifikatsiya qilingan foydalanuvchi ma'lumotlarini qaytaradi.",
        tags: ['Mobile Auth'],
        security: [['sanctum' => []]]
    )]
    #[OA\Response(
        response: 200,
        description: "Foydalanuvchi ma'lumotlari",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'user', type: 'object', properties: [
                        new OA\Property(property: 'id',    type: 'integer', example: 5),
                        new OA\Property(property: 'name',  type: 'string',  example: 'Ali Valiyev'),
                        new OA\Property(property: 'email', type: 'string',  example: 'ali@example.com'),
                        new OA\Property(property: 'role',  type: 'string',  example: 'user'),
                    ]),
                ]),
            ]
        )
    )]
    #[OA\Response(
        response: 401,
        description: 'Autentifikatsiya talab qilinadi',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'status',  type: 'string', example: 'error'),
                new OA\Property(property: 'message', type: 'string', example: 'Unauthenticated.'),
            ]
        )
    )]
    public function me(): JsonResponse
    {
        $user = $this->mobileAuthRepository->getMe();

        return response()->json([
            'status' => 'success',
            'data'   => ['user' => $user],
        ], 200);
    }

    /**
     * Profil: ism, email, telefon, ta'lim (maktab, sinf).
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'name'         => 'sometimes|required|string|max:255',
            'email'        => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone'        => 'nullable|string|max:32',
            'school_name'  => 'nullable|string|max:255',
            'grade'        => 'nullable|string|max:50',
            'school_id'    => 'nullable|integer|exists:schools,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'fail',
                'data'   => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $updated = $this->mobileAuthRepository->updateProfile($data);

        return response()->json([
            'status' => 'success',
            'data'   => ['user' => $updated],
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Element;
use App\Models\Formula;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    #[OA\Get(
        path: "/api/v1/dashboard/stats",
        summary: "Tizim statistikalarini olish",
        tags: ["Dashboard"]
    )]
    #[OA\Response(
        response: 200,
        description: "Muvaffaqiyatli javob",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "data", properties: [
                    new OA\Property(property: "stats", properties: [
                        new OA\Property(property: "total_elements", type: "integer", example: 118),
                        new OA\Property(property: "total_lessons", type: "integer", example: 25),
                        new OA\Property(property: "total_formulas", type: "integer", example: 50),
                        new OA\Property(property: "total_quizzes", type: "integer", example: 10),
                        new OA\Property(property: "total_users", type: "integer", example: 150),
                        new OA\Property(property: "active_languages", type: "integer", example: 3)
                    ], type: "object")
                ], type: "object")
            ]
        )
    )]
    public function stats()
    {
        $stats = [
            'total_elements' => Element::count(),
            'total_lessons' => Lesson::count(),
            'total_formulas' => Formula::count(),
            'total_quizzes' => Quiz::count(),
            'total_users' => User::count(),
            'active_languages' => Language::where('is_active', true)->count(),
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'stats' => $stats
            ]
        ]);
    }

    #[OA\Get(
        path: "/api/v1/dashboard/activity",
        summary: "Oxirgi faolliklarni olish",
        tags: ["Dashboard"]
    )]
    #[OA\Response(
        response: 200,
        description: "Muvaffaqiyatli javob",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "data", type: "object")
            ]
        )
    )]
    public function activity()
    {
        // For now, return some mock or latest items as activity
        $latest_elements = Element::with('translations')->latest()->take(5)->get();
        $latest_users = User::latest()->take(5)->get();
        $latest_formulas = Formula::with('translations')->latest()->take(5)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'latest_elements' => $latest_elements,
                'latest_users' => $latest_users,
                'latest_formulas' => $latest_formulas,
            ]
        ]);
    }
}

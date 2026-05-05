<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\ElementController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\MineController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\FormulaController;
use App\Http\Controllers\Api\ChemicalReactionController;
use App\Http\Controllers\Api\ChemicalReactionTypeController;
use App\Http\Controllers\Api\ChemicalReactionSymbolController;
use App\Http\Controllers\Api\StandaloneQuizController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MobileAuthController;
use App\Http\Controllers\Api\MobileReviewController;
use App\Http\Controllers\Api\V1\AppSettingController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\AuthorExperienceController;
use App\Http\Controllers\Api\V1\AuthorAdditionalInfoController;
use App\Http\Controllers\Api\V1\DocumentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('api.key')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);
        });
    });

    // Mobile Auth routes
    Route::prefix('mobile/auth')->group(function () {
        Route::post('/register', [MobileAuthController::class, 'register']);
        Route::post('/login',    [MobileAuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [MobileAuthController::class, 'logout']);
            Route::get('/me',      [MobileAuthController::class, 'me']);
            Route::put('/profile', [MobileAuthController::class, 'updateProfile']);
        });
    });

    // Mobile Reviews (auth ixtiyoriy)
    Route::get('mobile/reviews/summary', [MobileReviewController::class, 'summary']);
    Route::post('mobile/reviews',        [MobileReviewController::class, 'store']);

    // Public routes
    Route::get('elements', [ElementController::class, 'index']);
    Route::get('elements/{element}', [ElementController::class, 'show']);
    Route::get('lessons', [LessonController::class, 'index']);
    Route::get('lessons/{lesson}', [LessonController::class, 'show']);
    Route::get('mines', [MineController::class, 'index']);
    Route::get('mines/{mine}', [MineController::class, 'show']);
    Route::get('formulas', [FormulaController::class, 'index']);
    Route::get('formulas/{formula}', [FormulaController::class, 'show']);
    Route::get('chemical-reactions', [ChemicalReactionController::class, 'index']);
    Route::get('standalone-quizzes', [StandaloneQuizController::class, 'index']);
    Route::get('standalone-quizzes/{id}', [StandaloneQuizController::class, 'show'])->whereNumber('id');
    Route::get('settings', [AppSettingController::class, 'index']);
    Route::get('author/experience', [AuthorExperienceController::class, 'index']);
    Route::get('author/additional-info', [AuthorAdditionalInfoController::class, 'index']);

    Route::get('documents', [DocumentController::class, 'index']);
    Route::get('documents/{document}', [DocumentController::class, 'show']);

    Route::get('neighbor-countries', [\App\Http\Controllers\Api\NeighborCountryController::class, 'index']);
    Route::get('neighbor-countries/{id}', [\App\Http\Controllers\Api\NeighborCountryController::class, 'show']);
    Route::get('geography-topics', [\App\Http\Controllers\Api\GeographyTopicController::class, 'index']);
    Route::get('geography-topics/{id}', [\App\Http\Controllers\Api\GeographyTopicController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('languages', LanguageController::class);
        Route::apiResource('elements', ElementController::class)->except(['index', 'show']);
        Route::apiResource('users', UserController::class);
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('mines', MineController::class)->except(['index', 'show']);
        Route::apiResource('lessons', LessonController::class)->except(['index', 'show']);
        Route::apiResource('formulas', FormulaController::class)->except(['index', 'show']);
        
        // App Settings & Reviews
        Route::post('settings', [AppSettingController::class, 'update']);
        Route::apiResource('author/experience', AuthorExperienceController::class)->except(['index']);
        Route::apiResource('author/additional-info', AuthorAdditionalInfoController::class)->except(['index']);
        Route::apiResource('reviews', ReviewController::class)->only(['index', 'destroy']);
        Route::post('reviews', [ReviewController::class, 'store']); // Allow authenticated users to store
        
        // Dashboard
        Route::get('dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('dashboard/activity', [DashboardController::class, 'activity']);
        
        // Quizzes
        Route::get('lessons/{lesson}/quiz', [\App\Http\Controllers\Api\QuizController::class, 'showByLesson']);
        Route::post('quizzes/{quiz}/sync', [\App\Http\Controllers\Api\QuizController::class, 'syncQuestions']);
        Route::apiResource('quizzes', \App\Http\Controllers\Api\QuizController::class)->except(['index']);

        Route::apiResource('chemical-reaction-types', ChemicalReactionTypeController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('chemical-reaction-symbols', ChemicalReactionSymbolController::class)->only(['store', 'update', 'destroy']);

        Route::post('standalone-quizzes', [StandaloneQuizController::class, 'store']);
        Route::put('standalone-quizzes/{id}', [StandaloneQuizController::class, 'update'])->whereNumber('id');
        Route::delete('standalone-quizzes/{id}', [StandaloneQuizController::class, 'destroy'])->whereNumber('id');

        Route::post('documents', [DocumentController::class, 'store']);
        /** PDF yangilash: brauzer multipart + PUT ba'zida fayl kelmay qoladi — POST qabul qilamiz */
        Route::post('documents/{document}', [DocumentController::class, 'update']);
        Route::put('documents/{document}', [DocumentController::class, 'update']);
        Route::delete('documents/{document}', [DocumentController::class, 'destroy']);

        // Geography routes
        Route::apiResource('neighbor-countries', \App\Http\Controllers\Api\NeighborCountryController::class);
        Route::apiResource('geography-topics', \App\Http\Controllers\Api\GeographyTopicController::class);
    });
});

<?php

use Illuminate\Support\Facades\Route;

// استدعاء كافة الكنترولرات الإصدار الأول (V1)
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BoothController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\FairEditionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\BookCommentController;
use App\Http\Controllers\BookRatingController;
use App\Http\Controllers\EventCommentController;
use App\Http\Controllers\EventRatingController;
use App\Http\Controllers\EventBookingController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FairEditionPublisherController;

/*
|--------------------------------------------------------------------------
| API Routes - مشروع معرض دمشق الدولي للكتاب (النظام المتكامل)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // 1. المسارات العامة (Public Routes)
    // -----------------------------------------------------------------
    // تسجيل الدخول والاشتراك
    Route::post('/login', [UserController::class, 'login']);
    Route::post('/register', [UserController::class, 'store']); 

    // مسارات العرض (index & show) المتاحة للزوار بدون تسجيل دخول
    Route::apiResource('books', BookController::class)->only(['index', 'show']);
    Route::apiResource('authors', AuthorController::class)->only(['index', 'show']);
    Route::apiResource('publishers', PublisherController::class)->only(['index', 'show']);
    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
    Route::apiResource('events', EventController::class)->only(['index', 'show']);
    Route::apiResource('booths', BoothController::class)->only(['index', 'show']);
    Route::apiResource('halls', HallController::class)->only(['index', 'show']);
    Route::apiResource('fair-editions', FairEditionController::class)->only(['index', 'show']);
    
    // عرض التعليقات والتقييمات للجمهور
    Route::apiResource('book-comments', BookCommentController::class)->only(['index', 'show']);
    Route::apiResource('event-comments', EventCommentController::class)->only(['index', 'show']);


    // 2. المسارات المحمية (Protected Routes)
    // -----------------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function () {

        // --- إدارة الكيانات الأساسية (للمشرفين والناشرين) ---
        Route::apiResource('books', BookController::class)->except(['index', 'show']);
        Route::apiResource('authors', AuthorController::class)->except(['index', 'show']);
        Route::apiResource('publishers', PublisherController::class)->except(['index', 'show']);
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::apiResource('events', EventController::class)->except(['index', 'show']);
        Route::apiResource('booths', BoothController::class)->except(['index', 'show']);
        Route::apiResource('halls', HallController::class)->except(['index', 'show']);
        Route::apiResource('fair-editions', FairEditionController::class)->except(['index', 'show']);

        // --- إدارة الاشتراكات والحجوزات (العمليات) ---
        Route::apiResource('fair-edition-publishers', FairEditionPublisherController::class);
        Route::apiResource('event-bookings', EventBookingController::class);
        // --- التفاعل والتعليقات (للمستخدمين المسجلين) ---
        Route::apiResource('book-comments', BookCommentController::class)->except(['index', 'show']);
        Route::apiResource('book-ratings', BookRatingController::class);
        Route::apiResource('event-comments', EventCommentController::class)->except(['index', 'show']);
        Route::apiResource('event-ratings', EventRatingController::class);
        Route::apiResource('favorites', FavoriteController::class);
        
        // --- إدارة النظام والصلاحيات ---
        Route::apiResource('users', UserController::class)->except(['store']); 
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class)->only(['index', 'show']);
        Route::apiResource('notifications', NotificationController::class);

        // تسجيل الخروج
        Route::post('/logout', [UserController::class, 'logout']);
    });
});
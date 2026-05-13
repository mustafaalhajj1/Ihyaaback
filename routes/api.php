<?php

use Illuminate\Support\Facades\Route;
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

Route::prefix('v1')->group(function () {

    // 1. المسارات العامة (متاحة للجميع بدون تسجيل دخول)
    // ---------------------------------------------------------
    Route::post('/login', [UserController::class, 'login']);
    Route::post('/register', [UserController::class, 'store']); // تسجيل الناشر
    Route::post('/register/visitor', [UserController::class, 'registerVisitor']); // تسجيل الزائر

    // عرض البيانات الأساسية للزوار
    Route::apiResource('books', BookController::class)->only(['index', 'show']);
    Route::apiResource('authors', AuthorController::class)->only(['index', 'show']);
    Route::apiResource('publishers', PublisherController::class)->only(['index', 'show']);
    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
    Route::apiResource('events', EventController::class)->only(['index', 'show']);
    Route::apiResource('booths', BoothController::class)->only(['index', 'show']);
    Route::apiResource('halls', HallController::class)->only(['index', 'show']);
    Route::apiResource('fair-editions', FairEditionController::class)->only(['index', 'show']);
    
    // التعليقات والتقييمات للقراءة فقط
    Route::apiResource('book-comments', BookCommentController::class)->only(['index', 'show']);
    Route::apiResource('event-comments', EventCommentController::class)->only(['index', 'show']);
    Route::apiResource('book-ratings', BookRatingController::class)->only(['index', 'show']);
    Route::apiResource('event-ratings', EventRatingController::class)->only(['index', 'show']);


    // 2. المسارات المحمية (تتطلب Bearer Token)
    // ---------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function () {

        // التفاعل مع الفعاليات والكتب (إضافة/تحديث/حذف)
        Route::apiResource('book-ratings', BookRatingController::class)->except(['index', 'show']);
        Route::apiResource('event-ratings', EventRatingController::class)->except(['index', 'show']);
        Route::apiResource('book-comments', BookCommentController::class)->except(['index', 'show']);
        Route::apiResource('event-comments', EventCommentController::class)->except(['index', 'show']);

        // الحجوزات: (الكنترولر سيعرض لكل شخص بياناته، والأدمن يرى الكل)
        Route::apiResource('event-bookings', EventBookingController::class);

        Route::apiResource('favorites', FavoriteController::class);
        Route::apiResource('notifications', NotificationController::class);
        
        // مسار الحساب الشخصي (رؤية البيانات، التعديل، أو حذف الحساب)
        Route::apiResource('users', UserController::class)->only(['show', 'update', 'destroy']);
        
        Route::post('/logout', [UserController::class, 'logout']);

        // --- أ) صلاحيات الناشرين والمسؤولين (Publisher & Admin) ---
        Route::middleware('checkRole:publisher,admin')->group(function () {
            Route::apiResource('books', BookController::class)->except(['index', 'show']);
            Route::apiResource('authors', AuthorController::class)->except(['index', 'show']);
            Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
            Route::apiResource('booths', BoothController::class)->except(['index', 'show']);
            Route::apiResource('halls', HallController::class)->except(['index', 'show']);
            Route::apiResource('fair-editions', FairEditionController::class)->except(['index', 'show']);
            Route::apiResource('fair-edition-publishers', FairEditionPublisherController::class);
        });

        // --- ب) صلاحيات المسؤولين (Admin) فقط ---
        Route::middleware('checkRole:admin')->group(function () {
            // الأدمن فقط هو من يرى قائمة المستخدمين كاملة
            Route::get('users', [UserController::class, 'index']); 
            
            Route::apiResource('events', EventController::class)->except(['index', 'show']); 
            Route::apiResource('publishers', PublisherController::class)->except(['index', 'show']); 
            Route::apiResource('roles', RoleController::class);
            Route::apiResource('permissions', PermissionController::class)->only(['index', 'show']);
        });
    });
});
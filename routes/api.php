<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    UserController, BookController, PublisherController, AuthorController,
    CategoryController, EventController, BoothController, HallController,
    FairEditionController, RoleController, PermissionController, BookCommentController,
    BookRatingController, EventCommentController, EventRatingController,
    EventBookingController, FavoriteController, NotificationController,
    FairEditionPublisherController
};

Route::prefix('v1')->group(function () {

    // ==========================================================
    // 1. المسارات العامة (Public) - متاحة للجميع (بمن فيهم المستخدم الزائر)
    // ==========================================================
    Route::post('/login', [UserController::class, 'login']);
    Route::post('/register/visitor', [UserController::class, 'registerVisitor']);
    Route::post('/register', [UserController::class, 'store']); 

    // مسارات العرض (Index & Show) متاحة للجميع بدون Token
    Route::get('books', [BookController::class, 'index']);
    Route::get('books/{book}', [BookController::class, 'show']);
    
    Route::get('authors', [AuthorController::class, 'index']); // رؤية قائمة المؤلفين
    Route::get('authors/{author}', [AuthorController::class, 'show']); // رؤية تفاصيل مؤلف
    
    Route::get('publishers', [PublisherController::class, 'index']);
    Route::get('publishers/{publisher}', [PublisherController::class, 'show']);
    
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{category}', [CategoryController::class, 'show']);

    Route::get('events', [EventController::class, 'index']);
    Route::get('events/{event}', [EventController::class, 'show']);

    Route::get('booths', [BoothController::class, 'index']);
    Route::get('booths/{booth}', [BoothController::class, 'show']);

    Route::get('halls', [HallController::class, 'index']);
    Route::get('halls/{hall}', [HallController::class, 'show']);

    Route::get('fair-editions', [FairEditionController::class, 'index']);
    Route::get('fair-editions/{fairEdition}', [FairEditionController::class, 'show']);

    // التعليقات والتقييمات للرؤية العامة
    Route::get('book-comments', [BookCommentController::class, 'index']);
    Route::get('event-comments', [EventCommentController::class, 'index']);


    // ==========================================================
    // 2. المسارات المحمية (Authenticated) - تتطلب Token
    // ==========================================================
    Route::middleware('auth:sanctum')->group(function () {
        
        Route::post('/logout', [UserController::class, 'logout']);

        // التفاعل (للمستخدم المسجل)
        Route::apiResource('favorites', FavoriteController::class);
        Route::apiResource('book-ratings', BookRatingController::class)->except(['index', 'show']);
        Route::apiResource('event-ratings', EventRatingController::class)->except(['index', 'show']);
        Route::apiResource('book-comments', BookCommentController::class)->except(['index', 'show']);
        Route::apiResource('event-comments', EventCommentController::class)->except(['index', 'show']);
        
        Route::apiResource('notifications', NotificationController::class);
        Route::apiResource('event-bookings', EventBookingController::class);

        // إدارة الحساب الشخصي
        Route::apiResource('users', UserController::class)->only(['show', 'update', 'destroy']);

        // ------------------------------------------------------
        // أ) صلاحيات الناشر والمسؤول (Publisher & Admin)
        // ------------------------------------------------------
        Route::middleware('checkRole:Publisher,Admin')->group(function () {
            // الناشر يحتاج إضافة وتعديل الكتب والمؤلفين
            Route::apiResource('books', BookController::class)->except(['index', 'show']);
            
            // تعديل AuthorController: الناشر والأدمن يستطيعون الإضافة والتعديل
            Route::apiResource('authors', AuthorController::class)->except(['index', 'show', 'destroy']);
            
            Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
            Route::apiResource('booths', BoothController::class)->except(['index', 'show']);
            Route::apiResource('halls', HallController::class)->except(['index', 'show']);
            Route::apiResource('fair-editions', FairEditionController::class)->except(['index', 'show']);
            Route::apiResource('fair-edition-publishers', FairEditionPublisherController::class);
        });

        // ------------------------------------------------------
        // ب) صلاحيات المسؤول فقط (Admin Only)
        // ------------------------------------------------------
        Route::middleware('checkRole:Admin')->group(function () {
            
            // الإدارة الشاملة للمؤلفين (بما فيها الحذف)
            Route::delete('authors/{author}', [AuthorController::class, 'destroy']);
            
            // إدارة المستخدمين والصلاحيات
            Route::get('users', [UserController::class, 'index']); 
            Route::apiResource('roles', RoleController::class);
            Route::apiResource('permissions', PermissionController::class);
            
            Route::apiResource('events', EventController::class)->except(['index', 'show']);
            Route::apiResource('publishers', PublisherController::class)->except(['index', 'show']);
            
            Route::apiResource('users', UserController::class); 
        });
    });

});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    UserController, BookController, PublisherController, AuthorController,
    CategoryController, EventController, BoothController, HallController,
    FairEditionController, RoleController, PermissionController, BookCommentController,
    BookRatingController, EventCommentController, EventRatingController,
    EventBookingController, FavoriteController, NotificationController,
    FairEditionPublisherController, DashboardController, MapController,
    RecommendationController
};

Route::prefix('v1')->group(function () {

    // ==========================================================
    // 1. المسارات العامة (Public) - متاحة للجميع بدون Token
    // ==========================================================
    Route::post('/login', [UserController::class, 'login']);
    Route::post('/register/visitor', [UserController::class, 'registerVisitor']);
    Route::post('/register', [UserController::class, 'store']); 

    // استعراض البيانات الأساسية للمعرض (للزوار العاديين والمسجلين)
    Route::get('books', [BookController::class, 'index']);
    Route::get('books/{book}', [BookController::class, 'show']);
    
    Route::get('authors', [AuthorController::class, 'index']); 
    Route::get('authors/{author}', [AuthorController::class, 'show']); 
    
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

    // قراءة وعرض التعليقات الشجرية للكتب والفعاليات متاحة للجميع عامةً
    Route::get('book-comments', [BookCommentController::class, 'index']);
    Route::get('event-comments', [EventCommentController::class, 'index']);

    // عرض التقييمات ومتوسطات التقييم للكتب والفعاليات علناً للجميع (بدون توكن)
    Route::get('book-ratings', [BookRatingController::class, 'index']);
    Route::get('event-ratings', [EventRatingController::class, 'index']);
    Route::get('event-ratings/averages', [EventRatingController::class, 'averageRatings']); // مسار متوسطات الفعاليات الدقيق

    // نظام التوصية الذكي (متاح عامةً، والـ Controller يتعرف على المستخدم إن وُجد لتخصيص النتائج)
    Route::get('recommendations', [RecommendationController::class, 'getRecommendations']);


    // ==========================================================
    // 2. المسارات المحمية (Authenticated) - تتطلب Token صالح
    // ==========================================================
    Route::middleware('auth:sanctum')->group(function () {
        
        Route::post('/logout', [UserController::class, 'logout']);

        // 🗺️ مسارات الخريطة التفاعلية والبحث الذكي عن دور النشر والأجنحة
        Route::prefix('map')->group(function () {
            Route::get('/overview', [MapController::class, 'getMapOverview']);       // جلب المخطط (للمسجلين فقط)
            Route::get('/search', [MapController::class, 'searchPublisherLocation']); // البحث الذكي (للمسجلين فقط)
        });

        // التفاعل والتقييمات الحصرية للمسجلين فقط (تتطلب توكن للإرسال، التعديل، والحذف)
        $exceptRoutes = ['index', 'show'];
        Route::apiResource('favorites', FavoriteController::class);
        
        // مسارات التقييمات والتعليقات المحمية (تم استثناء العرض هنا لأنه نُقل للأعلى بالمسارات العامة)
        Route::apiResource('book-ratings', BookRatingController::class)->except($exceptRoutes);
        Route::apiResource('event-ratings', EventRatingController::class)->except($exceptRoutes);
        Route::apiResource('book-comments', BookCommentController::class)->except($exceptRoutes);
        Route::apiResource('event-comments', EventCommentController::class)->except($exceptRoutes);
        
        // 🔔 مسارات نظام الإشعارات المتكامل والمخصص للمسجلين (قراءة، تحديث، وتعيين الكل كمقروء)
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::get('notifications/{notification}', [NotificationController::class, 'show']);
        Route::put('notifications/{notification}', [NotificationController::class, 'update']);
        Route::patch('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']); 
        
        // نظام الحجوزات والجدول الشخصي للمسجلين
        Route::apiResource('event-bookings', EventBookingController::class);

        // إدارة الحساب الشخصي 
        Route::get('users/profile/{user}', [UserController::class, 'show']);
        Route::put('users/profile/{user}', [UserController::class, 'update']);
        Route::delete('users/profile/{user}', [UserController::class, 'destroy']);

        // ------------------------------------------------------
        // أ) صلاحيات الناشر والمسؤول (Publisher & Admin)
        // ------------------------------------------------------
        Route::middleware('checkRole:Publisher,Admin')->group(function () use ($exceptRoutes) {
            Route::get('dashboard/stats', [DashboardController::class, 'index']);

            Route::apiResource('books', BookController::class)->except($exceptRoutes);
            Route::apiResource('authors', AuthorController::class)->except(['index', 'show', 'destroy']);
            Route::apiResource('categories', CategoryController::class)->except($exceptRoutes);
            Route::apiResource('booths', BoothController::class)->except($exceptRoutes);
            Route::apiResource('halls', HallController::class)->except($exceptRoutes);
            Route::apiResource('fair-editions', FairEditionController::class)->except($exceptRoutes);
            Route::apiResource('fair-edition-publishers', FairEditionPublisherController::class);
        });

        // ------------------------------------------------------
        // ب) صلاحيات المسؤول فقط (Admin Only)
        // ------------------------------------------------------
        Route::middleware('checkRole:Admin')->group(function () use ($exceptRoutes) {
            Route::get('dashboard/pending-requests', [DashboardController::class, 'pendingRequests']);
            Route::post('dashboard/handle-request', [DashboardController::class, 'handleRequest']);

            Route::delete('authors/{author}', [AuthorController::class, 'destroy']);
            Route::apiResource('roles', RoleController::class);
            Route::apiResource('permissions', PermissionController::class);
            
            Route::apiResource('events', EventController::class)->except($exceptRoutes);
            Route::apiResource('publishers', PublisherController::class)->except($exceptRoutes);
            
            Route::get('users', [UserController::class, 'index']);
            Route::apiResource('users', UserController::class)->except(['index', 'show', 'update', 'destroy']); 
        });
    });

    // ==========================================================
    // 3. مسار مسك الأخطاء التلقائي للمستخدمين غير المسجلين (Fallback)
    // ==========================================================
    Route::fallback(function () {
        return response()->json([
            'status'  => false,
            'message' => 'عذراً، الرابط غير صحيح أو ليس لديك صلاحية للوصول (يرجى إرسال التوكين الصحيح).'
        ], 404, [], JSON_UNESCAPED_UNICODE);
    });

});
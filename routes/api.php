<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('catalog')->group(function () {
            Route::get('/', [CatalogController::class, 'index']);
            Route::get('/{drugId}', [CatalogController::class, 'show']);
            Route::post('/fefo-preview', [CatalogController::class, 'fefoPreview']);
        });

        Route::middleware('role:SUPER_ADMIN')->prefix('admin')->group(function () {
            // مسارات الإدارة العليا والتدقيق
        });

        Route::middleware('role:WAREHOUSE_ADMIN,SUPER_ADMIN')->prefix('warehouse')->group(function () {
            // مسارات المخزون والتشغيلات واعتماد الطلبات
        });

        Route::middleware('role:PHARMACY_USER,SUPER_ADMIN')->prefix('pharmacy')->group(function () {
            // مسارات الكتالوج، السلة، الطلبات، والذمم
        });

        Route::middleware('role:SALES_REP,SUPER_ADMIN')->prefix('rep')->group(function () {
            // مسارات التوصيل، OTP/QR، والعهدة النقدية
        });
    });
});
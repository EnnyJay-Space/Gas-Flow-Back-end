<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post("register", [AuthController::class, "register"]);
Route::post("login", [AuthController::class, "login"]);

Route::middleware("auth:api")->group(function () {
    Route::post("logout", [AuthController::class, "logout"]);
    Route::get("/user", function (Request $request) {
        return $request->user();
    });
});


Route::middleware("auth:api")->group(function () {
    // Vendor Management
    Route::apiResource("vendors", App\Http\Controllers\VendorController::class)->except(["store", "destroy"]);
    Route::post("vendors/{vendor}/products", [App\Http\Controllers\VendorController::class, "addProduct"]);
    Route::put("vendors/{vendor}/products/{product}", [App\Http\Controllers\VendorController::class, "updateProduct"]);
    Route::delete("vendors/{vendor}/products/{product}", [App\Http\Controllers\VendorController::class, "deleteProduct"]);
});



Route::middleware("auth:api")->group(function () {
    // Customer Management
    Route::apiResource("customers", App\Http\Controllers\CustomerController::class)->except(["store", "destroy", "index"]);
    Route::post("customers/{customer}/addresses", [App\Http\Controllers\CustomerController::class, "addAddress"]);
    Route::put("customers/{customer}/addresses/{address}", [App\Http\Controllers\CustomerController::class, "updateAddress"]);
    Route::delete("customers/{customer}/addresses/{address}", [App\Http\Controllers\CustomerController::class, "deleteAddress"]);
});



Route::middleware("auth:api")->group(function () {
    // Order Management
    Route::get("orders", [App\Http\Controllers\OrderController::class, "index"]);
    Route::post("orders", [App\Http\Controllers\OrderController::class, "store"]);
    Route::get("orders/{order}", [App\Http\Controllers\OrderController::class, "show"]);
    Route::put("orders/{order}/status", [App\Http\Controllers\OrderController::class, "updateStatus"]);
});



Route::middleware("auth:api")->group(function () {
    // Payment Management
    Route::post("orders/{order}/payments", [App\Http\Controllers\PaymentController::class, "processPayment"]);
    Route::get("payments/{payment}", [App\Http\Controllers\PaymentController::class, "show"]);
});



Route::middleware("auth:api")->group(function () {
    // Review Management
    Route::get("reviews", [App\Http\Controllers\ReviewController::class, "index"]);
    Route::post("reviews", [App\Http\Controllers\ReviewController::class, "store"]);
    Route::get("reviews/{review}", [App\Http\Controllers\ReviewController::class, "show"]);
});


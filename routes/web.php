<?php

use App\Http\Controllers\OrderController;
use App\Models\order;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;



//home controller
Route::controller(HomeController::class)->group(function () {
    Route::get("/", "index")->name("home.index");
    Route::match(["get", "post"], "/login", "login")->name("login");
    Route::match(["get", "post"], "/signup", "signup")->name("signup");
    Route::get("/logout", "logout")->name("logout");

});

Route::middleware("auth")->group(function () {

    Route::controller(OrderController::class)->group(function () {
        Route::get("/add-to-cart/{id}", "addToCart")->name("addToCart");
        Route::get("/remove-from-cart/{id}", "removeFromCart")->name("removeFromCart");
        Route::get("/cart", "cart")->name("cart");
        Route::match(["get", "post"], "/checkout", "checkout")->name("checkout");

        //payment gateway
        // Route::post('/payment/start', 'order')->name('pay.now');
        // Route::post('/payment/status', 'paymentCallback')->name('status');

        

        // Route::get('/success','order')->name('oder.success');
    });


});






//admin Route

Route::prefix("admin")->group(function () {
    Route::get("/", action: [AdminController::class, "dashboard"])->name("admin.dashboard");

    Route::match(["get", "post"], "/login", [AdminController::class, "login"])->name("adminlogin");
    Route::get("/admin/logout", [AdminController::class, "logout"])->name("adminLogout");

    Route::middleware('auth:admin')->group(function () {         //this is line for secquerity perpuss;


        Route::controller(CategoryController::class)->group(function () {
            Route::prefix("category")->group(function () {
                Route::match(["get", "post"], "/", "manageCategory")->name("admin.category");
                Route::post("/{id}/update", "updateCategory")->name("admin.category.update");
                Route::post("/{id}/delete", "deleteCategory")->name("admin.category.delete");
            });
        });

        Route::controller(ProductController::class)->group(function () {
            Route::prefix("product")->group(function () {
                Route::get("/", "index")->name("admin.product.index");
                Route::get("/create", "insert")->name("admin.product.insert");
                Route::post("/create", "store")->name("admin.product.store");
                Route::get("/edit/{id}", "edit")->name("admin.product.edit");
                Route::post("/edit/{id}", "edit")->name("admin.product.update");
                Route::delete("/delete/{id}", "removeProduct")->name("admin.product.remove");
            });

        });
        Route::controller(orderController::class)->group(function () {
            Route::prefix("cart")->group(function () {
                Route::get("/", "manageCarts")->name("admin.cart.index");
            });
        });


    });



});





<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CardAccountingController;
use App\Http\Controllers\Admin\CardDesignController;
use App\Http\Controllers\Admin\CardTypeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::get('/auth/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/auth/login', [AuthController::class, 'login'])->name('adminauthlogin');
    Route::get('/auth/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/transaction', [TransactionController::class, 'index'])->name('admin.transaction');
        Route::get('/request', [CardAccountingController::class, 'index'])->name('admin.request');

        Route::get('/cardDesign', [CardDesignController::class, 'create'])->name('cardDesignForm');
        Route::post('/cardDesign', [CardDesignController::class, 'store'])->name('cardDesigncreate');
        Route::get('/cardDesignlist', [CardDesignController::class, 'index'])->name('cardDesignlist');
        Route::get('/cardDesignview/{data}', [CardDesignController::class, 'edit'])->name('cardDesignview');
        Route::post('/cardDesignupdate', [CardDesignController::class, 'update'])->name('cardDesignupdate');

        Route::get('/cardType', [CardTypeController::class, 'create'])->name('cardTypeForm');
        Route::post('/cardType', [CardTypeController::class, 'store'])->name('cardTypecreate');
        Route::get('/cardTypelist', [CardTypeController::class, 'index'])->name('cardTypelist');
        Route::get('/cardTypeview/{data}', [CardTypeController::class, 'edit'])->name('cardTypeview');
        Route::post('/cardTypeupdate', [CardTypeController::class, 'update'])->name('cardTypeupdate');

        Route::get('/location', [LocationController::class, 'create'])->name('locationForm');
        Route::post('/location', [LocationController::class, 'store'])->name('locationcreate');
        Route::get('/locationlist', [LocationController::class, 'index'])->name('locationlist');
        Route::get('/locationview/{data}', [LocationController::class, 'edit'])->name('locationview');
        Route::post('/locationupdate', [LocationController::class, 'update'])->name('locationupdate');

        Route::get('/testimonial/add', [TestimonialController::class, 'create'])->name('testimonial.view');
        Route::post('/testimonial/add', [TestimonialController::class, 'store'])->name('testimonial.add');
        Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial.all');
        Route::get('/testimonial/{id}/edit', [TestimonialController::class, 'edit'])->name('testimonial.edit');
        Route::post('/testimonial/{id}', [TestimonialController::class, 'update'])->name('testimonial.update');
        Route::post('/testimonial/{id}/delete', [TestimonialController::class, 'destroy'])->name('testimonial.delete');

        Route::get('/category', [CategoryController::class, 'index'])->name('category.view');
        Route::post('/category', [CategoryController::class, 'store'])->name('category.add');
        Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
        Route::post('/category/{id}/delete', [CategoryController::class, 'destroy'])->name('category.delete');

        Route::get('/blog', [BlogController::class, 'create'])->name('blogForm');
        Route::post('/blog', [BlogController::class, 'store'])->name('blogcreate');
        Route::get('/bloglist', [BlogController::class, 'index'])->name('bloglist');
        Route::get('/blog/{id}/edit', [BlogController::class, 'edit'])->name('blogview');
        Route::post('/blog/{id}', [BlogController::class, 'update'])->name('blogupdate');
        Route::post('/blog/{id}/delete', [BlogController::class, 'destroy'])->name('blogdelete');

        Route::get('/comments', [CommentController::class, 'index'])->name('comment.all');
        Route::post('/comments/{id}/delete', [CommentController::class, 'destroy'])->name('comment.delete');

        Route::get('/contacts', [ContactController::class, 'index'])->name('contact.all');
        Route::post('/contacts/{id}/delete', [ContactController::class, 'destroy'])->name('contact.delete');

        Route::get('/user/{usr}', [UserController::class, 'show'])->name('userView');
    });
});

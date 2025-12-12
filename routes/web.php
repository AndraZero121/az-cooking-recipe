<?php

use App\Http\Controllers\Admin\IngredientController as AdminIngredientController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\RecipeApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeLikeController;
use App\Http\Controllers\RecipeRatingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recipes/mine', [RecipeController::class, 'mine'])->name('recipes.mine');
    Route::get('/recipes/liked', [RecipeController::class, 'liked'])->name('recipes.liked');
    Route::get('/recipes/bookmarked', [RecipeController::class, 'bookmarked'])->name('recipes.bookmarked');
    Route::post('/recipes/{recipe}/like', [RecipeLikeController::class, 'toggle'])->name('recipes.like');
    Route::post('/recipes/{recipe}/bookmark', [BookmarkController::class, 'toggle'])->name('recipes.bookmark');
    Route::post('/recipes/{recipe}/rating', [RecipeRatingController::class, 'store'])->name('recipes.rate');
    Route::delete('/recipes/{recipe}/comments/{comment}', [CommentController::class, 'destroy'])->name('recipes.comments.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::post('/recipes/{recipe}/comments', [CommentController::class, 'store'])->name('recipes.comments.store');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/recipes');

    Route::get('/ingredients', [AdminIngredientController::class, 'index'])->name('ingredients.index');
    Route::post('/ingredients', [AdminIngredientController::class, 'store'])->name('ingredients.store');
    Route::patch('/ingredients/{ingredient}', [AdminIngredientController::class, 'update'])->name('ingredients.update');
    Route::delete('/ingredients/{ingredient}', [AdminIngredientController::class, 'destroy'])->name('ingredients.destroy');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::patch('/members/{user}/suspend', [MemberController::class, 'suspend'])->name('members.suspend');
    Route::patch('/members/{user}/activate', [MemberController::class, 'activate'])->name('members.activate');

    Route::get('/recipes', [RecipeApprovalController::class, 'index'])->name('recipes.index');
    Route::patch('/recipes/{recipe}/approve', [RecipeApprovalController::class, 'approve'])->name('recipes.approve');
    Route::patch('/recipes/{recipe}/reject', [RecipeApprovalController::class, 'reject'])->name('recipes.reject');
});

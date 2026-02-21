<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('auth.login');
});
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/register', function () {
    return view('auth.register');
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/quiz/{id}', [UserController::class, 'showQuiz'])->name('user.quiz.show');
    Route::post('/quiz/{id}/join', [UserController::class, 'joinQuiz'])->name('user.quiz.join');
    Route::post('/quiz/{id}/submit', [UserController::class, 'submitQuiz'])->name('user.quiz.submit');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/quiz', [AdminController::class, 'storeQuiz'])->name('admin.quiz.store');
    Route::put('/quiz/{id}', [AdminController::class, 'updateQuiz'])->name('admin.quiz.update');
    Route::get('/quiz/{id}', [AdminController::class, 'showQuiz'])->name('admin.quiz.show');
    Route::put('/question/{id}', [AdminController::class, 'updateQuestion'])->name('admin.question.update');
    Route::delete('/quiz/{id}', [AdminController::class, 'deleteQuiz'])->name('admin.quiz.destroy');
    Route::post('/quiz/{id}/question', [AdminController::class, 'storeQuestion'])->name('admin.question.store');
    Route::delete('/question/{id}', [AdminController::class, 'deleteQuestion'])->name('admin.question.destroy');
    Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.destroy');
    Route::get('/user/{id}/results', [AdminController::class, 'userResults'])->name('admin.user.results');
});

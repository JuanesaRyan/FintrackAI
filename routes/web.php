<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,TransactionController,ChatController,FinanceController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', fn () => auth()->check() ? redirect('dashboard') : view('welcome'))->name('home');
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'showLogin'])->name('login'); Route::post('/login',[AuthController::class,'login']); Route::get('/register',[AuthController::class,'showRegister'])->name('register'); Route::post('/register',[AuthController::class,'register']);});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard'); Route::get('/chat',[ChatController::class,'index'])->name('chat'); Route::post('/chat',[ChatController::class,'store'])->name('chat.store'); Route::resource('transactions',TransactionController::class); Route::get('/categories',[FinanceController::class,'categories'])->name('categories.index'); Route::post('/categories',[FinanceController::class,'storeCategory'])->name('categories.store'); Route::delete('/categories/{category}',[FinanceController::class,'destroyCategory'])->name('categories.destroy'); Route::get('/budgets',[FinanceController::class,'budgets'])->name('budgets.index'); Route::post('/budgets',[FinanceController::class,'storeBudget'])->name('budgets.store'); Route::get('/goals',[FinanceController::class,'goals'])->name('goals.index'); Route::post('/goals',[FinanceController::class,'storeGoal'])->name('goals.store'); Route::get('/analytics',[FinanceController::class,'analytics'])->name('analytics');});
Route::middleware('auth')->group(function(){Route::get('/chat/{chatMessage}/image',[ChatController::class,'image'])->name('chat.image');});

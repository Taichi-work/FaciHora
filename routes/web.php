<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ログイン後のみアクセス可能にするグループ
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 一覧
    Route::get('/work-logs', [WorkLogController::class, 'index'])->name('work_logs.index');
    
    // 新規作成
    Route::get('/work-logs/create', [WorkLogController::class, 'create'])->name('work_logs.create');
    Route::post('/work-logs', [WorkLogController::class, 'store'])->name('work_logs.store');
    
    // 詳細
    Route::get('/work-logs/{workLog}', [WorkLogController::class, 'show'])->name('work_logs.show');
    
    // 編集
    Route::get('/work-logs/{workLog}/edit', [WorkLogController::class, 'edit'])->name('work_logs.edit');
    Route::patch('/work-logs/{workLog}', [WorkLogController::class, 'update'])->name('work_logs.update');
    
    // 削除
    Route::delete('/work-logs/{workLog}', [WorkLogController::class, 'destroy'])->name('work_logs.destroy');
});

require __DIR__.'/auth.php';

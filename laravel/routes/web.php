<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\QueueController;
use App\Models\Queue;

Route::get('/login', [AdminController::class, 'login'])->name('login');
Route::post('/login', [AdminController::class, 'doLogin']);

Route::get('/admin', [AdminController::class, 'dashboard']);
Route::post('/admin/next', [QueueController::class, 'next']);
Route::post('/admin/prev', [QueueController::class, 'prev']);

Route::get('/', function () {
    return view('user');
});

Route::get('/get-antrian', function () {
    $current = Queue::where('status', 'calling')->value('number') ?? 0;
    $list = Queue::where('status', 'waiting')->orderBy('number')->get();

    return [
        'current' => $current,
        'list' => $list,
    ];
});


Route::get('/generate-antrian', function () {
    Queue::truncate(); // hapus semua data

    for ($i = 1; $i <= 20; $i++) {
        Queue::create([
            'number' => $i,
            'status' => 'waiting'
        ]);
    }

    return "Berhasil generate 10 antrian contoh!";
});
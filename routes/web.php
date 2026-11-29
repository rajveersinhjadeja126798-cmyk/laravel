<?php

use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('transfers.index');
});

Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
Route::get('/transfers/create', [TransferController::class, 'create'])->name('transfers.create');
Route::get('/transfers/{id}', [TransferController::class, 'show'])
    ->whereNumber('id')
    ->name('transfers.show');
Route::get('/transfers/{id}/edit', [TransferController::class, 'edit'])
    ->whereNumber('id')
    ->name('transfers.edit');

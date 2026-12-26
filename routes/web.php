<?php

use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('transfers.index');
});

Route::resource('transfers', TransferController::class)
    ->whereNumber('transfer');

<?php

use App\Http\Controllers\Staff\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Staff Routes (Area Kerja Developer A)
|--------------------------------------------------------------------------
| Semua route portal Staff berada di file ini agar tidak bentrok dengan
| route Admin atau route otentikasi inti di routes/web.php.
*/

Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::resource('tickets', TicketController::class);
    });

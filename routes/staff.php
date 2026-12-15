<?php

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
        // TODO (Dev A): Ganti stub ini dengan Route::resource('tickets', StaffTicketController::class)
        Route::view('/tickets', 'staff.tickets.index')->name('tickets.index');
    });

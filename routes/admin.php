<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin IT Routes (Area Kerja Developer B)
|--------------------------------------------------------------------------
| Semua route manajemen tiket Admin IT berada di file ini agar tidak
| bentrok dengan route Staff atau route otentikasi inti di routes/web.php.
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // TODO (Dev B): Ganti stub ini dengan controller tiket Admin IT (index, show, updateStatus, destroy)
        Route::view('/tickets', 'admin.tickets.index')->name('tickets.index');
    });

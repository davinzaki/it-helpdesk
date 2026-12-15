<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // TODO (Dev B): Query ringkasan tiket (Total, Open, In Progress, Closed)
        // sesuai role user (Staff: tiket milik sendiri, Admin: semua tiket).
        return view('dashboard');
    }
}

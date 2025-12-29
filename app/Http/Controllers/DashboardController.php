<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk anggota
     */
    public function anggota()
    {
        // Middleware akan dihandle di routes
        return view('dashboard.anggota', [
            'user' => Auth::user()
        ]);
    }
}

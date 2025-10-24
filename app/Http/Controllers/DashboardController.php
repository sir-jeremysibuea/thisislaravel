<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Contoh data sederhana untuk ditampilkan di dashboard
        $stats = [
            'users' => 123,      // placeholder
            'posts' => 27,
            'revenue' => 4500
        ];

        return view('dashboard', compact('stats')); // resources/views/dashboard.blade.php
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $title = 'Панель управления';
        $user = auth()->user();

        return view('dashboard', compact('title', 'user'));
    }
}

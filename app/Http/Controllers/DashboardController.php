<?php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $medications = $user->medications()->where('end_date', '>=', now())->get();
        $todayTakes = $user->medicationTakes()->whereDate('taken_at', today())->get();
        $unreadNotifications = $user->notifications()->where('read', false)->count();

        return view('pages.dashboard', compact('medications', 'todayTakes', 'unreadNotifications'));
    }
}
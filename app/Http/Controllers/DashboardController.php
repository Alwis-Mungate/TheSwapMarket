<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role === 'seller') {
            return redirect('/seller');
        }

        if ($user->role === 'admin') {
            return redirect('/superAdmin');
        }

        return redirect()->route('orders.index');
    }
}

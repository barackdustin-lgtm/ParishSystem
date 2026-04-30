<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * =========================
     * 🔐 LOGIN REDIRECTION BY ROLE
     * =========================
     */
    protected function authenticated(Request $request, $user)
    {
        // =========================
        // 👑 ADMIN
        // =========================
        if ($user->role === 'admin') {
            return redirect('/dashboard');
        }

        // =========================
        // 💰 ACCOUNTANT / TREASURER
        // =========================
        if ($user->role === 'accountant' || $user->role === 'treasurer') {
            return redirect('/finance');
        }

        // =========================
        // ⛪ PRIEST
        // =========================
        if ($user->role === 'priest') {
            return redirect('/admin/reports');
        }

        // =========================
        // 👤 CLERK (DEFAULT USER)
        // =========================
        if ($user->role === 'clerk') {
            return redirect('/admin/incomes');
        }

        // =========================
        // 🟡 FALLBACK SAFETY
        // =========================
        return redirect('/home');
    }
}
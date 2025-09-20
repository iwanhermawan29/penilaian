<?php

namespace App\Http\Controllers;             // ← tambahkan ini

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;      // ← impor Controller

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isRole('HRD')) {
            return view('dashboards.hrd');
        }

        if ($user->isRole('Direktur')) {
            return view('dashboards.direktur');
        }

        abort(403);
    }
}

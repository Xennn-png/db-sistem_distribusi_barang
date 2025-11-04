<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $pegawai = Auth::user();
        return view('user.dashboard', compact('pegawai'));
    }
}

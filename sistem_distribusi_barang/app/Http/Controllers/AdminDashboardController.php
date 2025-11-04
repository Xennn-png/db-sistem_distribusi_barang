<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $pegawai = Auth::user();
        return view('admin.dashboard', compact('pegawai'));
    }
}

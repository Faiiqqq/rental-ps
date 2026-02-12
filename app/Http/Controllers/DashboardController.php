<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Playstation;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalUser = User::count();

        $tersedia = Playstation::where('status', 'tersedia')->count();

        $dipakai = Playstation::where('status', 'dipakai')->count();

        $totalPs = Playstation::count();

        return view('layout.dashboard', compact(
            'totalUser',
            'tersedia',
            'dipakai',
            'totalPs'
        ));
    }
}

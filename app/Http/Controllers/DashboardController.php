<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboard.admin');
    }

    public function kasir(): View
    {
        return view('dashboard.kasir');
    }

    public function owner(): View
    {
        return view('dashboard.owner');
    }
}

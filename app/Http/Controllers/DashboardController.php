<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // página principal do backoffice
    public function index()
    {
        return view('dashboard.index');
    }
}

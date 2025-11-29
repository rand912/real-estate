<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerController extends Controller
{
    public function dashboard(): View
    {
        return view('ownr.dashboard');
    }
}

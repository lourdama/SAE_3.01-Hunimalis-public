<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        return view('bi.index', compact('user'));
    }
}
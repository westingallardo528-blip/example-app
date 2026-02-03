<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scan;
use Illuminate\Support\Facades\Auth;

class SummaryController extends Controller
{
public function index()
    {
        $scans = Scan::where('name', Auth::user()->name)
                    ->orderBy('scan_number')
                    ->get();

        return view('summary', compact('scans'));
    }
}

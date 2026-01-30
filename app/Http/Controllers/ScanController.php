<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scan;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:250',
            'dob'  => 'required|date',
            'dot'  => 'required|date',
            'scan_number'=> 'required',
            'physical_activity'=> 'required|numeric',
            'nutrition'=> 'required|numeric',
            'enviroment'=> 'required|numeric',
            'psychological_wellbeing'=> 'required|numeric',
            'sleeping_regime'=> 'required|numeric',
        ]);

        $scan = Scan::create($validated);
        return view('summary', compact('scan'));
    }
}


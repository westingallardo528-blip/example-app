<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ScanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('scan', compact('user'));
    }

    public function store(Request $request)
    {
        // Validate common fields
        $rules = [
            'name' => 'required|max:250',
            'dob'  => 'required|date',
            'dot'  => 'required|date',
        ];

        // Add scan-specific rules for 4 scans
        for ($i = 1; $i <= 4; $i++) {
            $rules["scan{$i}_physical_activity"] = 'required|numeric|min:1|max:100';
            $rules["scan{$i}_nutrition"] = 'required|numeric|min:1|max:100';
            $rules["scan{$i}_enviroment"] = 'required|numeric|min:1|max:100';
            $rules["scan{$i}_psychological_wellbeing"] = 'required|numeric|min:1|max:100';
            $rules["scan{$i}_sleeping_regime"] = 'required|numeric|min:1|max:100';
        }

        $data = $request->validate($rules);

        // Create four Scan records
        $created = [];
        for ($i = 1; $i <= 4; $i++) {
            $created[] = Scan::create([
                'name' => $data['name'],
                'dob' => $data['dob'],
                'dot' => $data['dot'],
                'scan_number' => "Scan {$i}",
                'physical_activity' => $data["scan{$i}_physical_activity"],
                'nutrition' => $data["scan{$i}_nutrition"],
                'enviroment' => $data["scan{$i}_enviroment"],
                'psychological_wellbeing' => $data["scan{$i}_psychological_wellbeing"],
                'sleeping_regime' => $data["scan{$i}_sleeping_regime"],
            ]);
        }

        // Redirect to summary page with the newly created scans
        return view('summary', ['scans' => collect($created)]) 
            ->with('success', 'All 4 scans saved successfully.');
    }

    public function summary($userId)
    {
        // Fetch all scans for this user
        $scans = Scan::where('name', Auth::user()->name)->orderBy('created_at', 'desc')->get();
        return view('summary', compact('scans'));
    }

    public function pdf(Scan $scan)
    {
        $pdf = Pdf::loadView('summary_pdf', compact('scan'));
        return $pdf->stream('summary_' . $scan->id . '.pdf');
    }

    public function print(Scan $scan)
    {
        return view('summary_print', compact('scan'));
    }

    public function show(Scan $scan)
    {
        return view('summary', compact('scan'));
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scan;

class HomepageController extends Controller
{
    /**
     * Show homepage with all scans.
     */
    public function index()
    {
        $scans = Scan::all();
        return view('homepage', compact('scans'));
    }

    /**
     * Store 4 scans (Scan 1–4).
     */
    public function storeScans(Request $request)
    {
        $data = $request->validate([
            'scan1_physical_activity' => 'required|numeric|min:1|max:5',   
            'scan1_nutrition' => 'required|numeric|min:1|max:5',
            'scan1_environment' => 'required|numeric|min:1|max:5',
            'scan1_psychological_wellbeing' => 'required|numeric|min:1|max:5',
            'scan1_sleeping_regime' => 'required|numeric|min:1|max:5',
            'scan2_physical_activity' => 'required|numeric|min:1|max:5',
            'scan2_nutrition' => 'required|numeric|min:1|max:5',
            'scan2_environment' => 'required|numeric|min:1|max:5',
            'scan2_psychological_wellbeing' => 'required|numeric|min:1|max:5',
            'scan2_sleeping_regime' => 'required|numeric|min:1|max:5',
            'scan3_physical_activity' => 'required|numeric|min:1|max:5',
            'scan3_nutrition' => 'required|numeric|min:1|max:5',
            'scan3_environment' => 'required|numeric|min:1|max:5',
            'scan3_psychological_wellbeing' => 'required|numeric|min:1|max:5',
            'scan3_sleeping_regime' => 'required|numeric|min:1|max:5',
            'scan4_physical_activity' => 'required|numeric|min:1|max:5',
            'scan4_nutrition' => 'required|numeric|min:1|max:5',
            'scan4_environment' => 'required|numeric|min:1|max:5',
            'scan4_psychological_wellbeing' => 'required|numeric|min:1|max:5',
            'scan4_sleeping_regime' => 'required|numeric|min:1|max:5',
        ]);

        for ($i = 1; $i <= 4; $i++) {
            \App\Models\Scan::create([
                'scan_number' => "Scan $i",
                'physical_activity' => $data["scan{$i}_physical_activity"],
                'nutrition' => $data["scan{$i}_nutrition"],
                'environment' => $data["scan{$i}_environment"],
                'psychological_wellbeing' => $data["scan{$i}_psychological_wellbeing"],
                'sleeping_regime' => $data["scan{$i}_sleeping_regime"],
            ]);
        }

        return redirect()->route('homepage')->with('success', 'Scans saved successfully.');
    }

}

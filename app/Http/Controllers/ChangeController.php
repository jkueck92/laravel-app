<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Change;
use App\Models\Vehicle;
use App\Models\BreathingApparatus;

class ChangeController extends Controller
{
    
    public function index()
    {
        $changes = Change::with('breathingApparatus')->with('vehicle')->with('user')->orderByDesc('created_at')->get();
        return Inertia::render('changes/Index', [
            'changes' => $changes
        ]);
    }
    
    public function create(Request $request)
    {

        $vehicles = Vehicle::all();
        $breathingApparatuses = BreathingApparatus::all();

        return Inertia::render('changes/Create', [
            'vehicles' => $vehicles,
            'breathingApparatuses' => $breathingApparatuses,
        ]);
        
    }

    public function store(Request $request)
    {


        $change = Change::create([
            'breathing_apparatus_id' => $request->input('breathingApparatusId'),
            'vehicle_id' => $request->input('vehicleId'),
            'used_mask_identifier' => $request->input('usedMaskIdentifier'),
            'new_mask_identifier' => $request->input('newMaskIdentifier'),
            'used_regulator_identifier' => $request->input('usedRegulatorIdentifier'),
            'new_regulator_identifier' => $request->input('newRegulatorIdentifier'),
            'used_cylinder_identifier' => $request->input('usedCylinderIdentifier'),
            'user_id' => auth()->id()
        ]);

        return to_route('changes.index');
    }

}

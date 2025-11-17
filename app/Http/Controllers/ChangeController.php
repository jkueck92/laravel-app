<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Change;
use App\Models\Vehicle;
use App\Models\BreathingApparatus;
use App\Models\Check;

class ChangeController extends Controller
{
    
    public function index()
    {
        $changes = Change::with('breathingApparatus')->with('vehicle')->with('user')->with('check')->orderByDesc('created_at')->get();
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

        $check = Check::create([
            'fill_pressure' => $request->input('check.fillPressure'),
            'pressure_test_passed' => $request->input('check.pressureTestPassed'),
            'warning_device_ok' => $request->input('check.warningDeviceOk'),
            'warning_pressure' => $request->input('check.warningPressure'),
            'user_id' => auth()->id(),
            'breathing_apparatus_id' => $request->input('breathingApparatusId'),
            'change_id' => $change->id
        ]);

        return to_route('changes.index');
    }

}

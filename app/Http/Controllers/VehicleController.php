<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Vehicle;

class VehicleController extends Controller
{

    public function index()
    {
        $vehicles = Vehicle::orderBy('license_plate')->get();
        return Inertia::render('vehicles/Index', [
            'vehicles' => $vehicles
        ]);
    }
    
    public function create(Request $request)
    {
        return Inertia::render('vehicles/Create');
    }

    public function store(Request $request)
    {
        $vehicle = Vehicle::create([
            'description' => $request->input('description'),
            'license_plate' => $request->input('licensePlate'),
        ]);

        return to_route('vehicles.index');
    }

    public function show($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return Inertia::render('vehicles/Show', [
            'vehicle' => $vehicle
        ]);
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->update([
            'description' => $request->input('description'),
            'license_plate' => $request->input('licensePlate'),
        ]);

        return to_route('vehicles.index');
    }

}

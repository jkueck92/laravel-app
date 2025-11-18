<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\BreathingApparatus;

class BreathingApparatusController extends Controller
{
    
    public function index()
    {
        $breathingApparatuses = BreathingApparatus::orderBy('identifier')->get();
        return Inertia::render('breathing-apparatuses/Index', [
            'breathingApparatuses' => $breathingApparatuses
        ]);
    }
    
    public function create(Request $request)
    {
        return Inertia::render('breathing-apparatuses/Create');
    }

    public function store(Request $request)
    {
        $breathingApparatus = BreathingApparatus::create([
            'identifier' => $request->input('identifier'),
        ]);

        return to_route('breathing-apparatuses.index');
    }

    public function edit($id)
    {
        return Inertia::render('breathing-apparatuses/Edit', [
            'breathingApparatus' => BreathingApparatus::findOrFail($id),
        ]);
    }

    public function show($id)
    {
        $breathingApparatus = BreathingApparatus::findOrFail($id);
        return Inertia::render('breathing-apparatuses/Show', [
            'breathingApparatus' => $breathingApparatus
        ]);
    }

    public function update(Request $request, $id)
    {
        $breathingApparatus = BreathingApparatus::findOrFail($id);
        $breathingApparatus->update([
            'identifier' => $request->input('identifier'),
        ]);

        return to_route('breathing-apparatuses.index');
    }

}

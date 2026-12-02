<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MuralInspection;

class MuralInspectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $murals = MuralInspection::latest() -> get();
        return view('muralinspection.index', compact('murals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('muralinspection.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request -> validate([
            'mural_id' => 'required',
            'mural_name' => 'required',
            'mural_name' => 'required',
            'site_type' => 'required',
            'inspection_date' => 'required',
            'condition' => 'required',
            'affected_area_percent' => 'required',
            'inspection_notes' => 'required'
        ]);

        if ($request -> affected_area_percent >= 50 || $request -> condition == 'Damaged') {
            $request -> follow_up_priority = 'Urgent';
        }
        elseif ($request -> affected_area_percent >= 20 || $request -> condition == 'Peeling') {
            $request -> follow_up_priority = 'Scheduled';
        }
        else {
            $request -> follow_up_priority = 'Routine';
        }

        $validated['user_id'] = $request -> user() -> id;

        MuralInspection::create($validated);

        return redirect() -> route('muralinspection.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, MuralInspection $muralinspection)
    {
        //
        $murals = $muralinspection;
        return view('muralinspection.show', compact('murals'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, MuralInspection $muralinspection)
    {
        //
        $murals = $muralinspection;
        return view('muralinspection.edit', compact('murals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MuralInspection $muralinspection)
    {
        //
        $validated = $request -> validate([
            'mural_id' => 'required',
            'mural_name' => 'required',
            'mural_name' => 'required',
            'site_type' => 'required',
            'inspection_date' => 'required',
            'condition' => 'required',
            'affected_area_percent' => 'required',
            'inspection_notes' => 'required'
        ]);

        if ($request -> affected_area_percent >= 50 || $request -> condition == 'Damaged') {
            $request -> follow_up_priority = 'Urgent';
        }
        elseif ($request -> affected_area_percent >= 20 || $request -> condition == 'Peeling') {
            $request -> follow_up_priority = 'Scheduled';
        }
        else {
            $request -> follow_up_priority = 'Routine';
        }

        $validated['user_id'] = $request -> user() -> id;

        $muralinspection -> update($validated);

        return redirect() -> route('muralinspection.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MuralInspection $muralinspection)
    {
        //TEST
        $muralinspection -> delete();
        return redirect() -> route('muralinspection.index');
    }
}

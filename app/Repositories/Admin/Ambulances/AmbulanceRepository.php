<?php

namespace App\Repositories\Admin\Ambulances;

use App\Models\Ambulance;

class AmbulanceRepository implements AmbulanceRepositoryInterface {
    public function index()
    {
        $ambulances = Ambulance::all();
        return view('Dashboard.Admin.Ambulances.index', compact('ambulances'));
    }
    public function create()
    {
        return view('Dashboard.Admin.Ambulances.create');
    }
    public function store($request)
    {
        try {
            $ambulance = new Ambulance();
            $ambulance->car_number = $request->car_number;
            $ambulance->car_year_model = $request->car_year_model;
            $ambulance->car_type = $request->car_type;
            $ambulance->status = true; // New car is available

            // Translated fields
            $ambulance->car_model = $request->car_model;
            $ambulance->notes = $request->notes;

            // Saves the car and its translation
            $ambulance->save();

            flash(trans('ambulances.add_success'))->success();
            return redirect()->route('admin.ambulances.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }
    public function edit($id) {
        $ambulance = Ambulance::findOrFail($id);
        return view('Dashboard.Admin.Ambulances.edit', compact('ambulance'));
    }
    public function update($request) {
        try {
            $ambulance = Ambulance::findOrFail($request->id);

            $ambulance->car_number = $request->car_number;
            $ambulance->car_year_model = $request->car_year_model;
            $ambulance->car_type = $request->car_type;
            // Unchecked checkbox is not sent, so this gives false
            $ambulance->status = $request->has('status');

            // Translated fields
            $ambulance->car_model = $request->car_model;
            $ambulance->notes = $request->notes;
            $ambulance->save();

            flash(trans('ambulances.edit_success'))->success();
            return redirect()->route('admin.ambulances.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function destroy($request) {
        Ambulance::destroy($request->id);
        flash(trans('ambulances.delete_success'))->success();
        return redirect()->route('admin.ambulances.index');
    }
}
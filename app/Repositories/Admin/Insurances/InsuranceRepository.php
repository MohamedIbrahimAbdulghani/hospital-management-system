<?php

namespace App\Repositories\Admin\Insurances;

use App\Models\Insurance;

class InsuranceRepository implements InsuranceRepositoryInterface {
    public function index()
    {
        $insurances = Insurance::all();
        return view('Dashboard.Admin.Insurances.index', compact('insurances'));
    }

    public function create()
    {
        return view('Dashboard.Admin.Insurances.create' );
    }

    public function store($request)
    {
        // return $request;
        try {
            $insurances = new Insurance();
            $insurances->insurance_code = $request->insurance_code;
            $insurances->discount_percentage = $request->discount_percentage;
            $insurances->company_rate = $request->company_rate;
            $insurances->status = 1;
            $insurances->save();

            // insert trans
            $insurances->name = $request->name;
            $insurances->notes = $request->notes;
            $insurances->save();
            flash(trans('insurances.add_success'))->success();
            return redirect()->route('admin.insurances.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function edit($id) {
        $insurances = Insurance::findOrFail($id);
        return view('Dashboard.Admin.insurances.edit', compact('insurances'));
    }
    public function update($request)
    {
        try {
            // Get the record first
            $insurances = Insurance::findOrFail($request->id);

            $insurances->insurance_code = $request->insurance_code;
            $insurances->discount_percentage = $request->discount_percentage;
            $insurances->company_rate = $request->company_rate;
            // Checkbox: checked = 1, unchecked = 0
            $insurances->status = $request->has('status') ? 1 : 0;

            // Translated fields
            $insurances->name = $request->name;
            $insurances->notes = $request->notes;
            $insurances->save();

            flash(trans('insurances.edit_success'))->success();
            return redirect()->route('admin.insurances.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function destroy($request)
    {
        Insurance::destroy($request->id);
        flash(trans('insurances.delete_success'))->success();
        return redirect()->route('admin.insurances.index');
    }
}

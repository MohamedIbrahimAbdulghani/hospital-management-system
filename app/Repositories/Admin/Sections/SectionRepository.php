<?php

namespace App\Repositories\Admin\Sections;

use App\Repositories\Admin\Sections\SectionRepositoryInterface;
use App\Models\Section;

class SectionRepository implements SectionRepositoryInterface {

    public function index()
    {
        $sections = Section::all();
        return view('Dashboard.Admin.Sections.index', compact('sections'));
    }

    public function show($id)
    {
        $section = Section::with(['doctors.user', 'doctors.appointments'])->findOrFail($id);
        $doctors = $section->doctors;
        return view('Dashboard.Admin.Sections.show_doctors', compact('doctors', 'section'));
    }

    public function store($request)
    {
        try {
            Section::create([
                'name'        => $request->name,
                'description' => $request->description,
            ]);
            flash(trans('sections.add_success'))->success();
            return redirect()->route('admin.sections.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function update($request)
    {
        try {
            $section = Section::findOrFail($request->id);
            $section->update([
                'name'        => $request->name,
                'description' => $request->description,
            ]);
            flash(trans('sections.update_success'))->success();
            return redirect()->route('admin.sections.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function destroy($request)
    {
        try {
            Section::findOrFail($request->id)->delete();
            flash(trans('sections.delete_success'))->success();
            return redirect()->route('admin.sections.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back();
        }
    }
}

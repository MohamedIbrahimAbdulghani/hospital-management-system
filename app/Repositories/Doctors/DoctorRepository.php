<?php

namespace App\Repositories\Doctors;

use App\Models\Doctor;
use App\Models\Section;
use App\Repositories\Doctors\DoctorRepositoryInterface;

class DoctorRepository implements DoctorRepositoryInterface {
    public function index()
    {
        $doctors = Doctor::all();
        return view('Dashboard.Doctors.index', compact('doctors'));
    }
    public function create()
    {
        $sections = Section::all();
        return view('Dashboard.Doctors.create', compact('sections'));
    }
    public function store($request) {
        return $request;
    }
    public function edit($id) {

    }
    public function update($request, $id) {
        return $request;
    }
    public function destroy($id) {
        return $id;
    }
}

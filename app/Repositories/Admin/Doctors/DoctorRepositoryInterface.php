<?php

namespace App\Repositories\Admin\Doctors;


interface DoctorRepositoryInterface {
    public function index();
    public function create();
    public function store($request);
    public function edit($id);
    public function update($request, $id);
    public function destroy($request);
    public function update_password($request);
    public function change_status($id);
}
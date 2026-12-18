<?php


namespace App\Repositories\Services;

use App\Models\Service;

class ServicesRepository  implements ServicesRepositoryInterface {
    public function index() {
        $services = Service::all();
        return view('Dashboard.Services.index', compact('services'));
    }

    public function create() {

    }

    public function store($request) {

    }

    public function edit($id) {

    }

    public function update($request, $id) {

    }

    public function destroy($request) {

    }
}
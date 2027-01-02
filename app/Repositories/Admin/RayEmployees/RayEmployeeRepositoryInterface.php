<?php

namespace App\Repositories\Admin\RayEmployees;

interface RayEmployeeRepositoryInterface
{
    public function index();

    public function store($request);

    public function update($request, $id);

    public function destroy($id);

    public function rays();
}

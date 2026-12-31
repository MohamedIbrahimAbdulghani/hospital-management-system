<?php

namespace App\Repositories\Doctor;

interface LaboratoryRepositoryInterface
{
    public function store($request);

    public function update($request, $id);

    public function destroy($id);
}

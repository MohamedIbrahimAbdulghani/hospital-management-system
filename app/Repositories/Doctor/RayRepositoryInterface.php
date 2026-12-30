<?php

namespace App\Repositories\Doctor;

interface RayRepositoryInterface
{
    public function store($request);

    public function update($request, $id);

    public function destroy($id);
}
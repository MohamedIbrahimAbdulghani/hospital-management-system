<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRayEmployeeRequest;
use App\Http\Requests\UpdateRayEmployeeRequest;
use App\Repositories\Admin\RayEmployees\RayEmployeeRepositoryInterface;

class RayEmployeeController extends Controller
{
    private $rayEmployeeRepository;

    public function __construct(RayEmployeeRepositoryInterface $rayEmployeeRepository)
    {
        $this->rayEmployeeRepository = $rayEmployeeRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->rayEmployeeRepository->index();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRayEmployeeRequest $request)
    {
        return $this->rayEmployeeRepository->store($request);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRayEmployeeRequest $request, string $id)
    {
        return $this->rayEmployeeRepository->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->rayEmployeeRepository->destroy($id);
    }

    /**
     * عرض كل كشوفات الأشعة المطلوبة من الأطباء
     */
    public function rays()
    {
        return $this->rayEmployeeRepository->rays();
    }
}

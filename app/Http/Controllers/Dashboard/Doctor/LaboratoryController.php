<?php

namespace App\Http\Controllers\Dashboard\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLaboratoryRequest;
use App\Http\Requests\UpdateLaboratoryRequest;
use App\Repositories\Doctor\LaboratoryRepositoryInterface;

class LaboratoryController extends Controller
{
    private $laboratoryRepository;

    public function __construct(LaboratoryRepositoryInterface $laboratoryRepository)
    {
        $this->laboratoryRepository = $laboratoryRepository;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLaboratoryRequest $request)
    {
        return $this->laboratoryRepository->store($request);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLaboratoryRequest $request, string $id)
    {
        return $this->laboratoryRepository->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->laboratoryRepository->destroy($id);
    }
}

<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\Insurances\InsuranceRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\InsuranceRequest;

class InsuranceController extends Controller
{
    private $insuranceRepository;

    public function __construct(InsuranceRepositoryInterface $insuranceRepository)
    {
        $this->insuranceRepository = $insuranceRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->insuranceRepository->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->insuranceRepository->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InsuranceRequest $request)
    {
        return $this->insuranceRepository->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->insuranceRepository->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InsuranceRequest $request, string $id)
    {
        return $this->insuranceRepository->update($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        return $this->insuranceRepository->destroy($request);
    }
}
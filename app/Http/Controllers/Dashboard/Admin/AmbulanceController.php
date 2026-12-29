<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\Ambulances\AmbulanceRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\AmbulanceRequest;

class AmbulanceController extends Controller
{
    private $ambulanceRepository;

    public function __construct(AmbulanceRepositoryInterface $ambulanceRepository)
    {
        $this->ambulanceRepository = $ambulanceRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->ambulanceRepository->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->ambulanceRepository->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AmbulanceRequest $request)
    {
        return $this->ambulanceRepository->store($request);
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
        return $this->ambulanceRepository->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AmbulanceRequest $request, string $id)
    {
        return $this->ambulanceRepository->update($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        return $this->ambulanceRepository->destroy($request);
    }
}

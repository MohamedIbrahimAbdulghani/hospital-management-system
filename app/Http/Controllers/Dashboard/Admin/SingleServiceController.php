<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSingleServiceRequest;
use App\Http\Requests\UpdateSingleServiceRequest;
use App\Repositories\Admin\Services\ServicesRepositoryInterface;
use Illuminate\Http\Request;

class SingleServiceController extends Controller
{
    private $serviceRepository;

    public function __construct(ServicesRepositoryInterface $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->serviceRepository->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSingleServiceRequest $request)
    {
        return $this->serviceRepository->store($request);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSingleServiceRequest $request, string $id)
    {
        return $this->serviceRepository->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        return $this->serviceRepository->destroy($request);
    }
}

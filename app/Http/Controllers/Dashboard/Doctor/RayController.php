<?php

namespace App\Http\Controllers\Dashboard\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRayRequest;
use App\Http\Requests\UpdateRayRequest;
use App\Repositories\Doctor\RayRepositoryInterface;
use Illuminate\Http\Request;

class RayController extends Controller
{
    private $rayRepository;

    public function __construct(RayRepositoryInterface $rayRepository)
    {
        $this->rayRepository = $rayRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreRayRequest $request)
    {
        return $this->rayRepository->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->rayRepository->show($id);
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
    public function update(UpdateRayRequest $request, string $id)
    {
        return $this->rayRepository->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->rayRepository->destroy($id);
    }
}

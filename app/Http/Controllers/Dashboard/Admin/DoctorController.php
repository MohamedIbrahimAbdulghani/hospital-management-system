<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Doctor;
use App\Repositories\Admin\Doctors\DoctorRepositoryInterface;
use App\Http\Requests\DestroyDoctorRequest;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Http\Requests\UpdatePasswordRequest;

class DoctorController extends Controller
{
    private $doctorRepository;

    public function __construct(DoctorRepositoryInterface $doctorRepository)
    {
        $this->doctorRepository = $doctorRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->doctorRepository->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->doctorRepository->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDoctorRequest  $request)
    {
        return $this->doctorRepository->store($request);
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
        return $this->doctorRepository->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDoctorRequest  $request, string $id)
    {
        return $this->doctorRepository->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyDoctorRequest $request)
    {
        return $this->doctorRepository->destroy($request);
    }

    /**
     * Update the password of the specified resource in storage.
     */
    public function update_password(UpdatePasswordRequest $request)
    {
        return $this->doctorRepository->update_password($request);
    }

    public function change_status($id)
    {
        return $this->doctorRepository->change_status($id);
    }
}
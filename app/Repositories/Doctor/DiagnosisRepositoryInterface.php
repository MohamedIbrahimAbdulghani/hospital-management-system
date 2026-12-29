<?php

namespace App\Repositories\Doctor;

interface DiagnosisRepositoryInterface
{
    public function store($request);

    public function addReview($request);

    public function show($id);
}

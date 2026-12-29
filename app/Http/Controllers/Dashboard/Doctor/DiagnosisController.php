<?php

namespace App\Http\Controllers\Dashboard\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDiagnosisRequest;
use App\Http\Requests\StoreReviewRequest;
use App\Repositories\Doctor\DiagnosisRepositoryInterface;

class DiagnosisController extends Controller
{
    private $diagnosisRepository;

    public function __construct(DiagnosisRepositoryInterface $diagnosisRepository)
    {
        $this->diagnosisRepository = $diagnosisRepository;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDiagnosisRequest $request)
    {
        return $this->diagnosisRepository->store($request);
    }

    /**
     * إضافة مراجعة للمريض
     */
    public function addReview(StoreReviewRequest $request)
    {
        return $this->diagnosisRepository->addReview($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->diagnosisRepository->show($id);
    }
}

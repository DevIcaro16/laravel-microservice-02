<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEvaluation;
use App\Http\Resources\EvaluationResource;
use App\Jobs\EvaluationCreatedJob;
use App\Models\Evaluation;
use App\Services\CompanyService;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{

    protected $repository;
    protected $companyService;

    public function __construct(Evaluation $model, CompanyService $companyService)
    {
        $this->repository = $model;
        $this->companyService = $companyService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($company)
    {
        $evaluations = $this->repository->where('company', $company)->get();

        return EvaluationResource::collection($evaluations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEvaluation $request)
    {
        $response = $this->companyService->getCompany($request->get('company'));
        $status = $response->status();

        $company = json_decode($response->body());

        // dd($company->data->email);

        EvaluationCreatedJob::dispatch($company->data->email)->onQueue('queue_email');

        if ($status != 200) {
            return response()->json([
                'success' => false,
                'message' => 'Empresa inexistente!',
            ], $status);
        }

        $evaluation = $this->repository->create($request->validated());

        return new EvaluationResource($evaluation);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

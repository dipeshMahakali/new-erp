<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use App\Repositories\CommonRepository;
use App\Repositories\CompanyRepository;
use App\Services\CompanyService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;; 
use Illuminate\Routing\Controller;

class CompanyController extends Controller
{
    protected CompanyRepository $repository;
    protected CompanyService $service;
    protected CommonRepository $commonRepo;
    // protected TaxCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(CompanyRepository $repository,CommonRepository $commonRepo, CompanyService $service
    // , TaxCategoryDataTable $dataTable
    )
    {
        // Apply middleware for permissions
        $this->middleware('permission:company.list')->only(['index', 'list']);
        $this->middleware('permission:company.create')->only(['create', 'store']);
        $this->middleware('permission:company.update')->only(['edit', 'update']);
        $this->middleware('permission:company.delete')->only('destroy');
        $this->middleware('permission:company.restore')->only('restore');

        $this->repository = $repository;
        $this->service = $service;
        $this->commonRepo = $commonRepo;
        // $this->dataTable = $dataTable;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        $states = $this->commonRepo->getStates();
        $countries = $this->commonRepo->getCountries();
        return view('pages.masters.company.index', compact('pageConfigs','states','countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $company = $this->service->createCompany($validated);

            return AjaxResponse::success(message: __('messages.company.created'), data: $company, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'),
                errors: $e->getMessage()
            );
        }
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

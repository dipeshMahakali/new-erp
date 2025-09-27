<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Repositories\CommonRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CompanySwitchController extends Controller
{
    protected CommonRepository $repository;

    public function __construct(CommonRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('pages.select-company.index', ['pageConfigs' => $pageConfigs]);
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
    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'company_id' => 'required|string',
    //         'financial_year_id' => 'required|integer',
    //     ]);

    //     $company = $this->repository->getCompanyByUUID($request->company_id ,['id','name','state_id']);
    //     $financialYear = $this->repository->getFinancialYear($request->financial_year_id ,['id','name']);

    //     if (!$company || !$financialYear) {
    //         return AjaxResponse::error('Company not found.');
    //     }



    //     // store in session
    //     session([
    //         'company_id' => $company->id,
    //         'financial_year_id'    => $financialYear->id,
    //         'company_name' => $company->name.' [ '. $financialYear->name .' ]',
    //         'company_state_id' => $company->state_id,
    //     ]);

    //     return AjaxResponse::success('Company and year selected successfully.', [
    //         'company_id' => $company->id,
    //         'financial_year_id'    => $financialYear->id,
    //         'url' => route('dashboard')
    //     ]);
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => [
                'required',
                'string',
                'uuid',
                'exists:companies,uuid',
            ],
            'financial_year_id' => [
                'required',
                'integer',
                'exists:financial_years,id',
            ],
        ]);

        
        $company = $this->repository->getCompanyByUUID(
            $validated['company_id'],
            ['id', 'name', 'state_id']
        );

        $financialYear = $this->repository->getFinancialYear(
            $validated['financial_year_id'],
            ['id', 'name']
        );

        if (!$company || !$financialYear) {
            return AjaxResponse::error('Invalid company or financial year.');
        }

        // // Business rule: ensure user has access to this company
        // if (!auth()->user()->companies->contains('id', $company->id)) {
        //     return AjaxResponse::error('You do not have permission to access this company.');
        // }

        // // Business rule: ensure financial year belongs to the company
        // if ($financialYear->company_id !== $company->id) {
        //     return AjaxResponse::error('Financial year does not belong to the selected company.');
        // }

        // Store in session securely
        session([
            'company_id'         => $company->id,
            'financial_year_id'  => $financialYear->id,
            'company_name'       => $company->name . ' [ ' . $financialYear->name . ' ]',
            'company_state_id'   => $company->state_id,
        ]);

        return AjaxResponse::success('Company and financial year switched successfully.', [
            'company_id'        => $company->id,
            'financial_year_id' => $financialYear->id,
            'url'               => route('dashboard'),
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(): JsonResponse
    {
        $companies = $this->repository->getCompanies(['uuid', 'name']);
        $financialYears = $this->repository->getFinancialYears(['id', 'name']);

        $selectCompanyModal = view('pages.select-company.modal-select-company', compact('companies', 'financialYears'))->render();

        return AjaxResponse::success('Company selector modal loaded successfully.', [
            'html' => $selectCompanyModal,
        ]);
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

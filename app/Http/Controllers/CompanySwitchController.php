<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Repositories\CommonRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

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
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $companies = $user->companies()->get();


        $pageConfigs = ['myLayout' => 'blank'];
        return view('pages.company-selection.index', compact('pageConfigs', 'companies'));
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => [
                'required',
                'string',
                'uuid',
                'exists:companies,uuid',
            ],
        ]);

        $company = $this->repository->getCompanyByUUID(
            uuid: $validated['company_id'],
            columns: ['id', 'name', 'state_id'],
            with: ['currentFinancialYear']
        );

        // Check if company exists and has current financial year
        if (!$company) {
            return AjaxResponse::error('Invalid company.');
        }

        if (!$company->currentFinancialYear) {
            return AjaxResponse::error('Financial year not found for this company.');
        }

        session([
            'company_id'             => $company->id,
            'financial_year_id'      => $company->currentFinancialYear->id ?? null,
            'company_name'           => $company->name,
            'financial_year_name'    => $company->currentFinancialYear->name ?? null,
            'financial_year_start'   => $company->currentFinancialYear->start_date ?? null,
            'financial_year_end'     => $company->currentFinancialYear->end_date ?? null,
            'company_state_id'       => $company->state_id,
        ]);

        return AjaxResponse::success('Company and financial year switched successfully.', [
            'company_id'        => $company->id,
            'financial_year_id' => $company->currentFinancialYear->id,
            'url'               => route('dashboard'),
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $companies = $user->companies()->get();

        $selectCompanyModal = view('pages.company-selection.modal-company-selection', compact('companies'))->render();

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

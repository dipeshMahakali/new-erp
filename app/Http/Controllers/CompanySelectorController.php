<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Models\Company;
use App\Models\Year;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CompanySelectorController extends Controller
{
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
    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|integer',
            'year_id' => 'required|integer',
        ]);

        // Check if the company and year exist in the database
        $company = Company::where('id', $request->company_id)
            ->where('is_active', 'active')
            ->first();

        $year = Year::where('id', $request->year_id)
        ->where('is_active', true)
        ->first();

        // dd($year);
            
        if (!$company && $year) {
            return AjaxResponse::error('Company not found.');
        }

        // store in session
        session([
            'company_id' => $request->company_id,
            'year_id'    => $request->year_id,
            'company_name' => $company->name.' [ '. $year->name .' ]',
        ]);

        return AjaxResponse::success('Company and year selected successfully.', [
            'company_id' => $request->company_id,
            'year_id'    => $request->year_id,
            'url' => route('dashboard')
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(): JsonResponse
    {
        $years = Year::select('id','name')
            ->where('is_active', true)->get();

        $companies = Company::select('id','name')
            ->where('is_active', 'active')->get();

        $selectCompanyModal = view('pages.select-company.modal-select-company', compact('companies','years'))->render();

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

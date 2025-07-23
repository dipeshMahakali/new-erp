<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(): JsonResponse
    {
        $companies = [
            ['id' => 1, 'name' => 'Company A'],
            ['id' => 2, 'name' => 'Company B'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 1, 'name' => 'Company A'],
            ['id' => 2, 'name' => 'Company B'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 1, 'name' => 'Company A'],
            ['id' => 2, 'name' => 'Company B'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 1, 'name' => 'Company A'],
            ['id' => 2, 'name' => 'Company B'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 1, 'name' => 'Company A'],
            ['id' => 2, 'name' => 'Company B'],
            ['id' => 3, 'name' => 'Company C'],
            ['id' => 3, 'name' => 'Company C'],
        ];
        $selectCompanyModal = view('pages.select-company.modal-select-company', compact('companies'))->render();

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

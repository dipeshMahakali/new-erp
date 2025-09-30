<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreDairyAnalysisRequest;
use App\Http\Requests\UpdateDairyAnalysisRequest;
use App\Models\DairyAnalysis;
use App\Repositories\DairyAnalysisRepository;
use App\Services\DataTables\DairyAnalysisDataTable;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class DairyAnalysisController extends Controller
{   
    /** Index Page */
    public function index(): View
    {
        return view('pages.masters.dairy-analysis.index');
    }

/** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.dairy_analysis.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
        ];
        return AjaxResponse::success(message:__('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-dairy-analysis', compact('modalData'))->render(),
        ]);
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

<?php

namespace App\Http\Controllers;

use App\DataTables\TaxCategoryDataTable;
use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreTaxCategoryRequest;
use App\Models\TaxCategory;
use App\Repositories\TaxCategoryRepository;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TaxCategoryController extends Controller
{
    protected TaxCategoryRepository $repository;

    public function __construct(TaxCategoryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     return view('pages.masters.tax.index');
    // }

    public function index(TaxCategoryDataTable $dataTable)
    {
        return $dataTable->render('pages.masters.tax.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): JsonResponse
    {
        if (!request()->ajax()) {
            return response()->json([
                'message' => __('messages.request.type'),
                'status' => 'error'
            ], 400);
        }

        $accessories = [
            "title" => __('titles.tax_category.add'),
            "unique_id" => Str::uuid(),
        ];
        

        $uniqueId = Str::uuid();

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('accessories'))->render(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaxCategoryRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {

            // Check if the tax category already exists
            $validated['uuid'] = $request->uuid;
            $taxCategory = $this->repository->store($validated);

            return AjaxResponse::success(__('messages.tax_category.created'),$taxCategory,201);

        } catch (Exception $e) {

            return AjaxResponse::error(__('messages.common.unexpected_error'),$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TaxCategory $tax)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TaxCategory $tax)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaxCategory $tax)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaxCategory $tax)
    {
        //
    }
}

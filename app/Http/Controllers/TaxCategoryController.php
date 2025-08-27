<?php

namespace App\Http\Controllers;

use App\DataTables\TaxCategoryDataTable;
use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreTaxCategoryRequest;
use App\Http\Requests\UpdateTaxCategoryRequest;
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

    /** List (DataTable) */
    public function index(TaxCategoryDataTable $dataTable)
    {
        return $dataTable->render('pages.masters.tax.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $accessories = [
            "title" => __('titles.tax_category.add'),
            "uuid" => Str::uuid(),
            "data" => null,
            'form_mode' => 'create',
        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('accessories'))->render(),
        ]);
    }

    /** Store */
    public function store(StoreTaxCategoryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['uuid'] = $request->uuid;

            $taxCategory = $this->repository->store($validated);

            return AjaxResponse::success(__('messages.tax_category.created'), $taxCategory, 201);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Load Edit Modal */
    public function edit(Request $request, TaxCategory $taxCategory): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $accessories = [
            "title" => __('titles.tax_category.edit'),
            "uuid" => $taxCategory->uuid,
            "data" => $taxCategory,
            'form_mode' => 'edit',

        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('accessories'))->render(),
        ]);
    }

    /** Update */
    public function update(UpdateTaxCategoryRequest $request, TaxCategory $taxCategory): JsonResponse
    {
        $validated = $request->validated();

        try {
            // Update using repository
            $updated = $this->repository->update($taxCategory, $validated);

            return AjaxResponse::success(
                __('messages.tax_category.updated'),
                $updated
            );
        } catch (Exception $e) {
            return AjaxResponse::error(
                __('messages.common.unexpected_error'),
                $e->getMessage()
            );
        }
    }

    /** Delete */
    public function destroy(Request $request, TaxCategory $taxCategory): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            $this->repository->delete($taxCategory);
            return AjaxResponse::success(__('messages.tax_category.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }


    /** Load View Modal */
    public function show(Request $request, TaxCategory $taxCategory): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $accessories = [
            "title" => __('titles.tax_category.view'),
            "uuid" => $taxCategory->uuid,
            "data" => $taxCategory,
            'form_mode' => 'view',

        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('accessories'))->render(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreTaxCategoryRequest;
use App\Http\Requests\UpdateTaxCategoryRequest;
use App\Models\TaxCategory;
use App\Repositories\TaxCategoryRepository;
use App\Services\DataTables\TaxCategoryDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class TaxCategoryController extends Controller
{
    protected TaxCategoryRepository $repository;
    protected TaxCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(TaxCategoryRepository $repository, TaxCategoryDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:tax_category.list')->only(['index', 'list']);
        $this->middleware('permission:tax_category.create')->only(['create', 'store']);
        $this->middleware('permission:tax_category.update')->only(['edit', 'update']);
        $this->middleware('permission:tax_category.delete')->only('destroy');
        $this->middleware('permission:tax_category.restore')->only('restore');

        $this->repository = $repository;
        $this->dataTable = $dataTable;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = (int) session('company_id');
            return $next($request);
        });
    }

    /** Index Page */
    public function index(): View
    {
        return view('pages.masters.tax-category.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.tax_category.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
        ];
        // dd(view('_partials._modals.master.modal-tax-category', compact('modalData'))->render());
        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('modalData'))->render(),
        ]);
    }

    /** Store */
    public function store(StoreTaxCategoryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['uuid'] = $request->uuid;
            $validated['company_id'] = $this->companyId;

            $taxCategory = $this->repository->createWithNextCode($validated);

            return AjaxResponse::success(__('messages.tax_category.created'), $taxCategory, 201);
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

        $modalData = [
            'title'     => __('titles.tax_category.view'),
            'uuid'      => $taxCategory->uuid,
            'data'      => $taxCategory,
            'form_mode' => 'view',
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, TaxCategory $taxCategory): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.tax_category.edit'),
            'uuid'      => $taxCategory->uuid,
            'data'      => $taxCategory,
            'form_mode' => 'edit',
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('modalData'))->render(),
        ]);
    }

    /** Update */
    public function update(UpdateTaxCategoryRequest $request, TaxCategory $taxCategory): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($taxCategory, $validated);

            return AjaxResponse::success(__('messages.tax_category.updated'), $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Delete */
    public function destroy(Request $request, TaxCategory $taxCategory): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        if ($this->repository->hasAccounts($taxCategory)) {
            return AjaxResponse::error(__('messages.tax_category.has_accounts'));
        }

        try {
            $this->repository->delete($taxCategory);
            return AjaxResponse::success(__('messages.tax_category.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Restore */
    public function restore(Request $request, string $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid);
            return AjaxResponse::success(__('messages.tax_category.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** List (DataTable) */
    public function list(): JsonResponse
    {
        $query = $this->repository->dataTableQuery($this->companyId);
        return $this->dataTable->getData($query);
    }
}

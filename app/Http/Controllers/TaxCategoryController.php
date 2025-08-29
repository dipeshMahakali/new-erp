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
use Yajra\DataTables\Facades\DataTables;

class TaxCategoryController extends Controller
{
    protected TaxCategoryRepository $repository;
    protected TaxCategoryDataTable $dataTable;

    public function __construct(TaxCategoryRepository $repository,TaxCategoryDataTable $dataTable)
    {
        $this->repository = $repository;
    }

    /** List (DataTable) */
    public function index()
    {
        return view('pages.masters.tax-category.index');
        // return $dataTable->render('pages.masters.tax-category.index');
    }

    public function list(Request $request)
    {
        $query = TaxCategory::query()
            ->where('company_id', session('company_id'));
    
        return DataTables::of($query)
            ->filter(function ($query) use ($request) {
                // Status filter
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
    
                // Tax Category filter
                if ($request->filled('name')) {
                    $query->where('id', $request->name);
                }
            })
            ->editColumn('type', function ($row) {
                return ucfirst($row->type); // goods -> Goods
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at?->format('d-m-Y');
            })
            ->addColumn('action', function ($row) {
                return '
                 <div class="d-flex align-items-center justify-content-center gap-2">

                    <!-- Edit -->
                    <span data-uuid="' . $row->uuid . '" 
                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record">
                        <i class="icon-base text-warning ti tabler-edit"></i>
                    </span>

                    <!-- View -->
                    <span data-uuid="' . $row->uuid . '" 
                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon view-record">
                        <i class="icon-base text-primary ti tabler-eye"></i>
                    </span>

                    <!-- Delete -->
                    <span data-uuid="' . $row->uuid . '" 
                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record">
                        <i class="icon-base text-danger ti tabler-trash"></i>
                    </span>

                </div>';
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }
    
    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            "title" => __('titles.tax_category.add'),
            "uuid" => Str::uuid(),
            "data" => null,
            'form_mode' => 'create',
        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('modalData'))->render(),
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

    /** Load View Modal */
    public function show(Request $request, TaxCategory $taxCategory): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            "title" => __('titles.tax_category.view'),
            "uuid" => $taxCategory->uuid,
            "data" => $taxCategory,
            'form_mode' => 'view',

        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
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
            "title" => __('titles.tax_category.edit'),
            "uuid" => $taxCategory->uuid,
            "data" => $taxCategory,
            'form_mode' => 'edit',

        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('modalData'))->render(),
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
}

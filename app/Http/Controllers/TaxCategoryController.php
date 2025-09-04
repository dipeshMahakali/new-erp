<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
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
    protected int $companyId;
    
    public function __construct(TaxCategoryRepository $repository)
    {
        // Apply middleware for permissions
        $this->middleware('permission:tax_categories.list')->only('index');
        $this->middleware('permission:tax_categories.create')->only(['create', 'store']);
        $this->middleware('permission:tax_categories.update')->only(['edit', 'update']);
        $this->middleware('permission:tax_categories.delete')->only('destroy');
        $this->middleware('permission:tax_categories.restore')->only('restore');

        $this->repository = $repository;

        // Get company ID from session  
        $this->middleware(function ($request, $next) {
            $this->companyId = session('company_id');
            return $next($request);
        });
    }

    /** List (DataTable) */
    public function index(TaxCategoryDataTable $dataTable)
    {
        return view('pages.masters.tax-category.index');
        return $dataTable->render('pages.masters.tax-category.index');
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

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-tax-category', compact('modalData'))->render(),
        ]);
    }
    public function list(Request $request)
    {
        $query = TaxCategory::query()
            ->where('company_id', $this->companyId);
    
        return DataTables::of($query)
            ->editColumn('type', function ($row) {
                return ucfirst($row->type); // goods -> Goods
            })
            ->editColumn('status', function ($row) {
                return $row->deleted_at ?  '<span class="badge bg-label-danger">Deleted</span>'
                    : '<span class="badge bg-label-success">Active</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            ->addColumn('updated_by', function ($row) {
                return $row->updater?->name ?? '--';
            })
            ->addColumn('deleted_by', function ($row) {
                return $row->deleter?->name ?? '--';
            })
            ->addColumn('action', function ($row) {
                $buttons = '<div class="d-flex align-items-center justify-content-center gap-1">';
            
                // Edit button (only if not deleted and user has permission)
                if (!$row->deleted_at && auth()->user()->can('tax_categories.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record"
                                        title="Edit">
                                    <i class="icon-base text-warning ti tabler-edit"></i>
                                 </span>';
                }
            
                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('tax_categories.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="btn btn-text-secondary rounded-pill waves-effect btn-icon view-record"
                                    title="View">
                                 <i class="icon-base text-primary ti tabler-eye"></i>
                              </span>';
                }
            
                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('tax_categories.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                        title="Restore">
                                    <i class="icon-base text-success ti tabler-restore"></i>
                                 </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('tax_categories.delete')) {
                    // Active → show Delete button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record"
                                        title="Delete">
                                    <i class="icon-base text-danger ti tabler-trash"></i>
                                 </span>';
                }
            
                $buttons .= '</div>';
            
                return $buttons;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }


    /** Store */
    public function store(StoreTaxCategoryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['uuid'] = $request->uuid;
            $validated['code'] = TaxCategory::nextCode($validated['type']);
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
            "title" => __('titles.tax_category.edit'),
            "uuid" => $taxCategory->uuid,
            "data" => $taxCategory,
            'form_mode' => 'edit',

        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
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

    /** Restore */
    public function restore(Request $request, $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            $taxCategory = $this->repository->withTrashed()->where('uuid', $uuid)->first();

            if (!$taxCategory) {
                return AjaxResponse::error(__('messages.tax_category.not_found'));
            }

            $taxCategory->deleted_by = null; // optional
            $taxCategory->save();

            $taxCategory->restore();

            return AjaxResponse::success(__('messages.tax_category.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }


}

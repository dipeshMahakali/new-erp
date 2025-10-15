<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreTdsCategoryRequest;
use App\Http\Requests\UpdateTdsCategoryRequest;
use App\Models\TdsCategory;
use App\Repositories\TdsCategoryRepository;
use App\Services\DataTables\TdsCategoryDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TdsCategoryController extends Controller
{
    protected TdsCategoryRepository $repository;
    protected TdsCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(TdsCategoryRepository $repository, TdsCategoryDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:tds_category.list')->only(['index', 'list']);
        $this->middleware('permission:tds_category.create')->only(['create', 'store']);
        $this->middleware('permission:tds_category.update')->only(['edit', 'update']);
        $this->middleware('permission:tds_category.delete')->only('destroy');
        $this->middleware('permission:tds_category.restore')->only('restore');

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
        return view('pages.masters.tds-category.index');
    }

        /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.tds_category.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
        ];        
        return AjaxResponse::success(message:__('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-tds-category', compact('modalData'))->render(),
        ]);
    }

      /** Store */
    public function store(StoreTdsCategoryRequest $request): JsonResponse
    {
        // dd($request->toArray());
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;            
            $tdsCategory = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.tds_category.created'),data: $tdsCategory,code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }



    /** Load View Modal */
    public function show(Request $request, TdsCategory $tdsCategory): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }
        
        $modalData = [
            'title'     => __('titles.tds_category.view'),
            'uuid'      => null,
            'data'      => $tdsCategory,
            'form_mode' => 'view',
        ];

        return AjaxResponse::success(message:__('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-tds-category', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, TdsCategory $tdsCategory): JsonResponse
    {        
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }
       
        $modalData = [
            'title'     => __('titles.tds_category.edit'),
            'uuid'      => $tdsCategory->uuid,
            'data'      => $tdsCategory,
            'form_mode' => 'edit',
        ];
        
        return AjaxResponse::success(message:__('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-tds-category', compact('modalData'))->render(),
        ]);
    }

   /** Update */
    public function update(UpdateTdsCategoryRequest $request, TdsCategory $tdsCategory): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($tdsCategory, $validated);

            return AjaxResponse::success(message: __('messages.tds_category.updated'),data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

       /** Delete */
    public function destroy(Request $request, TdsCategory $tdsCategory): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        // if ($this->repository->canDelete($payeeCategory)) {
        //     return AjaxResponse::error(message: __('messages.unit.has_unit_conversion'));
        // }

        try {
            $this->repository->delete($tdsCategory);
            return AjaxResponse::success(message: __('messages.tds_category.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

     /** Restore */
    public function restore(Request $request, string $uuid): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid);
            return AjaxResponse::success(__('messages.tds_category.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** List (DataTable) */
    public function list(): JsonResponse
    {
        $data = $this->repository->all(
            columns: ['*'],
            with: ['creator:id,name', 'updater:id,name'],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status() 
            ],
            orderBy: 'category_name'
        );
        
        return $this->dataTable->getData($data);
    }
}

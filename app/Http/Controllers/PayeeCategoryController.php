<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StorePayeeCategoryRequest;
use App\Http\Requests\UpdatePayeeCategoryRequest;
use App\Models\PayeeCategory;
use App\Repositories\PayeeCategoryRepository;
use App\Services\DataTables\PayeeCategoryDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PayeeCategoryController extends Controller
{
    protected PayeeCategoryRepository $repository;
    protected PayeeCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(PayeeCategoryRepository $repository, PayeeCategoryDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:payee_category.list')->only(['index', 'list']);
        $this->middleware('permission:payee_category.create')->only(['create', 'store']);
        $this->middleware('permission:payee_category.update')->only(['edit', 'update']);
        $this->middleware('permission:payee_category.delete')->only('destroy');
        $this->middleware('permission:payee_category.restore')->only('restore');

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
        return view('pages.masters.payee-category.index');
    }

        /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.payee_category.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
        ];
        return AjaxResponse::success(message:__('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-payee-category', compact('modalData'))->render(),
        ]);
    }

      /** Store */
    public function store(StorePayeeCategoryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;            
            $payeeCategory = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.payee_category.created'),data: $payeeCategory,code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }



    /** Load View Modal */
    public function show(Request $request, PayeeCategory $payeeCategory): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.payee_category.view'),
            'uuid'      => null,
            'data'      => $payeeCategory,
            'form_mode' => 'view',
        ];

        return AjaxResponse::success(message:__('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-payee-category', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, PayeeCategory $payeeCategory): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.payee_category.edit'),
            'uuid'      => $payeeCategory->uuid,
            'data'      => $payeeCategory,
            'form_mode' => 'edit',
        ];

        return AjaxResponse::success(message:__('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-payee-category', compact('modalData'))->render(),
        ]);
    }

   /** Update */
    public function update(UpdatePayeeCategoryRequest $request, PayeeCategory $payeeCategory): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($payeeCategory, $validated);

            return AjaxResponse::success(message: __('messages.payee_category.updated'),data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

       /** Delete */
    public function destroy(Request $request, PayeeCategory $payeeCategory): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        // if ($this->repository->canDelete($payeeCategory)) {
        //     return AjaxResponse::error(message: __('messages.unit.has_unit_conversion'));
        // }

        try {
            $this->repository->delete($payeeCategory);
            return AjaxResponse::success(message: __('messages.payee_category.deleted'));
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
            return AjaxResponse::success(__('messages.payee_category.restored'));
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
            orderBy: 'payee_category'
        );
        
        return $this->dataTable->getData($data);
    }
}

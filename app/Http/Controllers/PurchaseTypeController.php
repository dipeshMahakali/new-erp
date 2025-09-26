<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StorePurchaseTypeRequest;
use App\Http\Requests\UpdatePurchaseTypeRequest;
use App\Models\PurchaseType;
use App\Models\TaxCategory;
use App\Repositories\PurchaseTypeRepository;
use App\Repositories\CommonRepository;
use App\Services\DataTables\PurchaseTypeDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class PurchaseTypeController extends Controller
{
    protected PurchaseTypeRepository $repository;
    protected PurchaseTypeDataTable $dataTable;

    protected CommonRepository $commonRepository;
    protected int $companyId;

    public function __construct(PurchaseTypeRepository $repository, PurchaseTypeDataTable $dataTable, CommonRepository $commonRepository)
    {
        // Apply middleware for permissions
        $this->middleware('permission:purchase_type.list')->only(['index', 'list']);
        $this->middleware('permission:purchase_type.create')->only(['create', 'store']);
        $this->middleware('permission:purchase_type.update')->only(['edit', 'update']);
        $this->middleware('permission:purchase_type.delete')->only('destroy');
        $this->middleware('permission:purchase_type.restore')->only('restore');

        $this->repository = $repository;
        $this->commonRepository = $commonRepository;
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
        return view('pages.masters.purchase-type.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $purchaseType = $this->commonRepository->getAccounts($this->companyId, ['name', 'id']);
        // dd($purchaseType->toArray());
        $modalData = [
            'title'     => __('titles.purchase_types.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
            'purchaseType' => $purchaseType,
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-purchase-type', compact('modalData'))->render()],
            code: 200
        );
    }

    /** Store */
    public function store(StorePurchaseTypeRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;
            // $validated['code'] = $this->repository->nextCode($this->companyId);
            // dd($validated);
            $purchaseType = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.purchase_type.created'), data: $purchaseType, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'),
                errors: $e->getMessage()
            );
        }
    }

    /** Load View Modal */
    public function show(Request $request, PurchaseType $purchaseType): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $purchaseTypes = $this->commonRepository->getAccounts($this->companyId, ['name', 'id']);

        $modalData = [
            'title'     => __('titles.purchase_types.view'),
            'uuid'          => null,
            'data'      => $purchaseType,
            'form_mode' => 'view',
            'purchaseType' => $purchaseTypes,
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-purchase-type', compact('modalData'))->render()],
            code: 200
        );
    }

    /** Load Edit Modal */
    public function edit(Request $request, PurchaseType $purchaseType): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }
        $purchaseTypes = $this->commonRepository->getAccounts($this->companyId, ['name', 'id']);

        $modalData = [
            'title'     => __('titles.purchase_types.edit'),
            'uuid'      => $purchaseType->uuid,
            'data'      => $purchaseType,
            'form_mode' => 'edit',
            'purchaseType' => $purchaseTypes,
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-purchase-type', compact('modalData'))->render()],
            code: 200
        );
    }

    /** Update */
    public function update(UpdatePurchaseTypeRequest $request, PurchaseType $purchaseType): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($purchaseType, $validated);

            return AjaxResponse::success(
                message: __('messages.purchase_type.updated'),
                data: $updated,
                code: 200
            );
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'),
                errors: $e->getMessage()
            );
        }
    }

    /** Delete */
    public function destroy(Request $request, PurchaseType $purchaseType): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(
                message: __('messages.messages.request.type'),
            );
        }

        if ($this->repository->hasAccounts($purchaseType)) {
            return AjaxResponse::error(
                message: __('messages.purchase_type.has_accounts'),
            );
        }

        try {
            $this->repository->delete($purchaseType);

            return AjaxResponse::success(message: __('messages.purchase_type.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'),
                errors: $e->getMessage()
            );
        }
    }

    /** Restore */
    public function restore(Request $request, string $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(
                message: __('messages.messages.request.type'),
            );
        }

        try {
            $this->repository->restoreByUuid($uuid);
            return AjaxResponse::success(message: __('messages.purchase_type.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'), errors: $e->getMessage());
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
            orderBy: 'name'
        );

        return $this->dataTable->getData($data);
    }
}

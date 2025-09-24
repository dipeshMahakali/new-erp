<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreBillSundryRequest;
use App\Http\Requests\UpdateBillSundryRequest;
use App\Models\BillSundry;
use App\Repositories\CommonRepository;
use App\Repositories\BillSundryRepository;
use App\Services\DataTables\BillSundryDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;


class BillSundryController extends Controller
{
    protected CommonRepository $commonRepository;
    protected BillSundryRepository $repository;
    protected BillSundryDataTable $dataTable;
    protected int $companyId;

    public function __construct(BillSundryRepository $repository, BillSundryDataTable $dataTable, CommonRepository $commonRepository)
    {
        // Apply middleware for permissions
        $this->middleware('permission:bill_sundry.list')->only(['index', 'list']);
        $this->middleware('permission:bill_sundry.create')->only(['create', 'store']);
        $this->middleware('permission:bill_sundry.update')->only(['edit', 'update']);
        $this->middleware('permission:bill_sundry.delete')->only('destroy');
        $this->middleware('permission:bill_sundry.restore')->only('restore');

        $this->repository = $repository;
        $this->dataTable = $dataTable;
        $this->commonRepository = $commonRepository;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = (int) session('company_id');
            return $next($request);
        });
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('pages.masters.bill-sundry.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $accounts = $this->commonRepository->getAccounts($this->companyId);

        $modalData = [
            'title'     => __('titles.bill_sundry.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
            'accounts' => $accounts,
        ];
        // dd(view('_partials._modals.master.modal-tax-category', compact('modalData'))->render());
        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-bill-sundry', compact('modalData'))->render(),
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBillSundryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();

            $validated['company_id'] = $this->companyId;
            $billSundry = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.bill_sundry.created'), data: $billSundry, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'), errors: $e->getMessage());
        }
    }

    /** Load View Modal */
    public function show(Request $request, BillSundry $billSundry): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $accounts = $this->commonRepository->getAccounts($this->companyId);

        $modalData = [
            'title'     => __('titles.bill_sundry.view'),
            'uuid'          => null,
            'data'      => $billSundry,
            'form_mode' => 'view',
            'accounts' => $accounts,
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-bill-sundry', compact('modalData'))->render(),],
            code: 200
        );
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, BillSundry $billSundry): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $accounts = $this->commonRepository->getAccounts($this->companyId);

        $modalData = [
            'title'     => __('titles.bill_sundry.view'),
            'uuid'      => $billSundry->uuid,
            'data'      => $billSundry,
            'form_mode' => 'edit',
            'accounts' => $accounts,
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-bill-sundry', compact('modalData'))->render(),],
            code: 200
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBillSundryRequest $request, BillSundry $billSundry)
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($billSundry, $validated);

            return AjaxResponse::success(
                message: __('messages.bill_sundry.updated'),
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

    /** Delete account */
    public function destroy(Request $request, BillSundry $billSundry): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {

            $this->repository->delete($billSundry);

            return AjaxResponse::success(message: __('messages.bill_sundry.deleted'));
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

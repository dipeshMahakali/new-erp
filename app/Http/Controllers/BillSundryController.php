<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreBillSundryRequest;
use App\Http\Requests\StoreTaxCategoryRequest;
use App\Http\Requests\UpdateTaxCategoryRequest;
use App\Models\BillSundry;
use App\Models\TaxCategory;
use App\Repositories\CommonRepository;
use App\Repositories\TaxCategoryRepository;
use App\Services\DataTables\TaxCategoryDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;


class BillSundryController extends Controller
{
    protected CommonRepository $commonRepository;
    protected TaxCategoryRepository $repository;
    protected TaxCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(TaxCategoryRepository $repository, TaxCategoryDataTable $dataTable, CommonRepository $commonRepository)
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
    public function index()
    {
        return view('pages.masters.bill-sundry.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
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
        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-bill-sundry', compact('modalData'))->render(),
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBillSundryRequest $request)
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $validated = $request->validated();
        


    }

    /**
     * Display the specified resource.
     */
    public function show(BillSundry $billSundry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BillSundry $billSundry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BillSundry $billSundry)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BillSundry $billSundry)
    {
        //
    }
}

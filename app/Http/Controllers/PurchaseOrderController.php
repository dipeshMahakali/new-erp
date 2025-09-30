<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Repositories\TaxCategoryRepository;
use App\Services\DataTables\TaxCategoryDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\View as FacadesView;
use Illuminate\Support\Str;

class PurchaseOrderController extends Controller
{
    protected TaxCategoryRepository $repository;
    protected TaxCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(TaxCategoryRepository $repository, TaxCategoryDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:purchase_order.list')->only(['index', 'list']);
        $this->middleware('permission:purchase_order.create')->only(['create', 'store']);
        $this->middleware('permission:purchase_order.update')->only(['edit', 'update']);
        $this->middleware('permission:purchase_order.delete')->only('destroy');
        $this->middleware('permission:purchase_order.restore')->only('restore');

        $this->repository = $repository;
        $this->dataTable = $dataTable;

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
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pages.vouchers.purchase-order.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        //
    }
}

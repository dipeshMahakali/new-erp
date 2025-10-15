<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StorePurchaseOrderRequest;
use App\Models\PurchaseOrder;
use App\Models\VoucherType;
use App\Services\MasterDataService;
use App\Services\PurchaseOrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PurchaseOrderController extends Controller
{
    protected PurchaseOrderService $service ;
    protected MasterDataService $masterService ;
    protected int $companyId;
    protected int $financialYearId;



    public function __construct(PurchaseOrderService $service, MasterDataService $masterService)
    {
        // Apply middleware for permissions
        // $this->middleware('permission:purchase_order.list')->only(['index']);
        $this->middleware('permission:purchase_order.create')->only(['create', 'store']);
        $this->middleware('permission:purchase_order.update')->only(['edit', 'update']);
        $this->middleware('permission:purchase_order.delete')->only('destroy');
        $this->middleware('permission:purchase_order.restore')->only('restore');

        $this->service = $service;
        $this->masterService = $masterService;

         // Get company ID from session
         $this->middleware(function ($request, $next) {
            $this->companyId = (int) session('company_id');
            $this->financialYearId = (int) session('financial_year_id');
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            return $this->service->list(
                companyId: $this->companyId,
                financialYearId: $this->financialYearId,
                request: $request
            );
        }

        $masterData = $this->masterService->purchaseOrderMasterData($this->companyId);
        $orderSerials = $this->service->getOrdersSerial(companyId: $this->companyId,financialYearId: $this->financialYearId);
        // dd($orderSerials->toArray());

        $purchaseOrders = $masterData['suppliers'];
        $suppliers      = $masterData['suppliers'];
        $brokers        = $masterData['brokers'];
        $conditions     = $masterData['conditions'];
        $items          = $masterData['items'];
        $destinations   = $masterData['destinations'];
    
        return view('pages.vouchers.purchase-order.index', compact('suppliers', 'brokers','conditions','items','destinations','orderSerials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $masterData = $this->masterService->purchaseOrderMasterData($this->companyId);

        $suppliers      = $masterData['suppliers'];
        $brokers        = $masterData['brokers'];
        $conditions     = $masterData['conditions'];
        $items          = $masterData['items'];
        $destinations   = $masterData['destinations'];
        
        $defaultDeliveryDays =  PurchaseOrder::DEFAULT_DELIVERY_DAYS;
        $orderInfo = $this->service->getNextVoucherNumber(companyId: $this->companyId, financialYearId: $this->financialYearId);
        $orderSerial = $orderInfo->order_serial;
        $orderNumber = $orderInfo->order_number;

        return view('pages.vouchers.purchase-order.create', compact('suppliers', 'brokers','conditions','defaultDeliveryDays','orderSerial','items','destinations'));
    }

    /**
     * Store a newly created purchase order in storage.
     */
    public function store(StorePurchaseOrderRequest $request): JsonResponse
    {
        try {
            $purchaseOrder = $this->service->createPurchaseOrder(
                $request->validated(),
                companyId: $this->companyId,
                financialYearId: $this->financialYearId
            );

            return AjaxResponse::success(
                message: __('messages.purchase_order.created'),
                data: $purchaseOrder
            );
        } catch (Throwable $e) {
            report($e);
            return AjaxResponse::error(
                message: __('messages.purchase_order.throwable_error'),
                errors: [], 
                code: 500
            );
        }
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
    public function edit(Request $request, ?PurchaseOrder $purchaseOrder = null): View|JsonResponse
    {
        if ($request->ajax() && $request->has('order_id')) {
            $order = PurchaseOrder::with('details.item')->find($request->order_id);
            return AjaxResponse::success(
                message: __('messages.purchase_order.created'),
                data: $order
            );
        }
        $masterData = $this->masterService->purchaseOrderMasterData($this->companyId);
        $orderSerials = $this->service->getOrdersSerial(companyId: $this->companyId,financialYearId: $this->financialYearId);

        $purchaseOrders = $masterData['suppliers'];
        $suppliers      = $masterData['suppliers'];
        $brokers        = $masterData['brokers'];
        $conditions     = $masterData['conditions'];
        $items          = $masterData['items'];
        $destinations   = $masterData['destinations'];
    
        
        return view('pages.vouchers.purchase-order.edit', compact('orderSerials','suppliers', 'brokers','conditions','items','destinations','orderSerials'));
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

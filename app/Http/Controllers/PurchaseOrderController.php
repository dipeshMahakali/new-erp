<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseOrderRequest;
use App\Models\PurchaseOrder;
use App\Services\MasterDataService;
use App\Services\PurchaseOrderService;
use App\Helpers\AjaxResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Routing\Controller;
use Throwable;

class PurchaseOrderController extends Controller
{
    protected PurchaseOrderService $service;
    protected MasterDataService $masterService;

    public function __construct(PurchaseOrderService $service, MasterDataService $masterService)
    {
        $this->middleware('permission:purchase_order.create')->only(['create', 'store']);
        $this->middleware('permission:purchase_order.update')->only(['edit', 'update']);
        $this->middleware('permission:purchase_order.delete')->only('destroy');
        $this->middleware('permission:purchase_order.restore')->only('restore');

        $this->service = $service;
        $this->masterService = $masterService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            return $this->service->list(
                companyId: company_id(),
                financialYearId: financial_year_id(),
                request: $request
            );
        }

        $masterData   = $this->masterService->purchaseOrderMasterData(company_id());
        $orderSerials = $this->service->getOrdersSerial(
            companyId: company_id(),
            financialYearId: financial_year_id()
        );

        extract($this->extractMasterData($masterData));

        return view('pages.vouchers.purchase-order.index', compact(
            'suppliers',
            'brokers',
            'conditions',
            'items',
            'destinations',
            'orderSerials'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $masterData = $this->masterService->purchaseOrderMasterData(company_id());
        extract($this->extractMasterData($masterData));

        $defaultDeliveryDays = PurchaseOrder::DEFAULT_DELIVERY_DAYS;

        $orderInfo = $this->service->getNextVoucherNumber(
            companyId: company_id(),
            financialYearId: financial_year_id()
        );

        return view('pages.vouchers.purchase-order.create', [
            'suppliers'          => $suppliers,
            'brokers'            => $brokers,
            'conditions'         => $conditions,
            'defaultDeliveryDays' => $defaultDeliveryDays,
            'orderSerial'        => $orderInfo->order_serial,
            'orderNumber'        => $orderInfo->order_number,
            'items'              => $items,
            'destinations'       => $destinations
        ]);
    }

    /**
     * Store a newly created purchase order in storage.
     */
    public function store(StorePurchaseOrderRequest $request): JsonResponse
    {
        try {
            $purchaseOrder = $this->service->createPurchaseOrder(
                $request->validated(),
                companyId: company_id(),
                financialYearId: financial_year_id()
            );

            return AjaxResponse::success(
                message: __('messages.purchase_order.created'),
                data: $purchaseOrder
            );
        } catch (Throwable $e) {
            report($e);
            return AjaxResponse::error(
                message: __('messages.purchase_order.throwable_error'),
                code: 500
            );
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, ?int $purchaseOrderId = null): View|JsonResponse
    {
        
        if ($request->ajax() && $request->has('purchase_order_id')) {

            if ($request->has('purchase_order_id')) {

                $purchaseOrder = $this->service->getEditData(
                    purchaseOrderId : $request->purchase_order_id,
                    companyId: company_id(),
                    financialYearId: financial_year_id()
                );
            }

            if ($purchaseOrder) {
                $purchaseOrder->load(['details']); 
            }
            
            if (!$purchaseOrder) {
                return AjaxResponse::error('Purchase order not found.', code: 404);
            }

            return AjaxResponse::success(
                message: __('messages.purchase_order.fetched'),
                data: $purchaseOrder
            );
        }
        $orderSerials = $this->service->getOrdersSerial(
            companyId: company_id(),
            financialYearId: financial_year_id()
        );

        $masterData = $this->masterService->purchaseOrderMasterData(company_id());
        extract($this->extractMasterData($masterData));

        return view('pages.vouchers.purchase-order.edit', compact(
            'orderSerials',
            'suppliers',
            'brokers',
            'conditions',
            'items',
            'destinations',
            'purchaseOrderId'
        ));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        try {
            // Example: Uncomment when service method exists
            // $updatedOrder = $this->service->updatePurchaseOrder($purchaseOrder, $request->validated());

            return AjaxResponse::success(
                message: __('messages.purchase_order.updated')
                // data: $updatedOrder
            );
        } catch (Throwable $e) {
            report($e);
            return AjaxResponse::error(
                message: __('messages.purchase_order.throwable_error'),
                code: 500
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseOrder $purchaseOrder): JsonResponse
    {
        try {
            // Example: Uncomment when service method exists
            // $this->service->deletePurchaseOrder($purchaseOrder);

            return AjaxResponse::success(
                message: __('messages.purchase_order.deleted')
            );
        } catch (Throwable $e) {
            report($e);
            return AjaxResponse::error(
                message: __('messages.purchase_order.throwable_error'),
                code: 500
            );
        }
    }

    /**
     * Extracts commonly used master data arrays.
     */
    private function extractMasterData(array $masterData): array
    {
        return [
            'suppliers'    => $masterData['suppliers'] ?? [],
            'brokers'      => $masterData['brokers'] ?? [],
            'conditions'   => $masterData['conditions'] ?? [],
            'items'        => $masterData['items'] ?? [],
            'destinations' => $masterData['destinations'] ?? [],
        ];
    }
}

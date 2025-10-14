<?php

namespace App\Services;

use App\DTOs\PurchaseOrderNumberDTO;
use App\Helpers\TaxHelper;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\VoucherType;
use App\Repositories\PurchaseOrderRepository;
use App\Services\DataTables\PurchaseOrderDataTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PurchaseOrderService
{
    protected VoucherService $voucherService;
    protected PurchaseOrderRepository $purchaseOrderRepo;
    protected LookupService $lookupService;
    protected PurchaseOrderDataTable $dataTable;

    public function __construct(VoucherService $voucherService, PurchaseOrderRepository $purchaseOrderRepo, LookupService $lookupService, PurchaseOrderDataTable $dataTable)
    {
        $this->voucherService = $voucherService;
        $this->lookupService = $lookupService;
        $this->purchaseOrderRepo = $purchaseOrderRepo;
        $this->dataTable  = $dataTable;
    }

    public function getNextVoucherNumber(int $companyId, int $financialYearId): PurchaseOrderNumberDTO
    {
        $lastSerial = $this->purchaseOrderRepo->getNextVoucherSerial($companyId, $financialYearId);

        $nextSerial = $lastSerial + 1;
        
        $prefix = 'PO';

        $financialYearName = session('financial_year_name') ?? now()->format('Y');
        
        $year = str_replace(['-', ' ', 'FY'], '', $financialYearName);

        if (strlen($year) > 4) {
            $year = substr($year, -4);
        }

        return new PurchaseOrderNumberDTO(
            order_serial: $nextSerial,
            order_number: sprintf("%s-%s-%04d", $prefix, $year, $nextSerial)
        );
    }

    public function createPurchaseOrder(array $data, int $companyId, int $financialYearId)
    {
        return DB::transaction(function () use ($data, $companyId, $financialYearId) {

            [$masterData, $items] = $this->prepareOrderData($data, $companyId, $financialYearId);
            $purchaseOrder = PurchaseOrder::create($masterData);
            foreach ($items as &$item) {
                $item['purchase_order_id'] = $purchaseOrder->id;
            }

            foreach ($items as $item) {
                $purchaseOrder->details()->create($item);
            }

            return $purchaseOrder->load('details');
        });
    }


    public function prepareOrderData($data, $companyId, $financialYearId) : array
    {
        $accountDetail  =  $this->lookupService->getAccount($companyId, $data['account_id']);
        $brokerDetail   =  $this->lookupService->getBroker($companyId, $data['broker_id']);

        $orderInfo = $this->getNextVoucherNumber(companyId: $companyId, financialYearId: $financialYearId);
        $destinationDetail  = $this->lookupService->getDestinationData($companyId, $data['destination_id']);

        $grandTotal      = 0;
        $totalTax        = 0;
        $totalQuantity   = 0;
        $subTotal        = 0;

        $accountType = $accountDetail['account_transaction_type'];

        $orderData = [
            'uuid'              => $data['uuid'],
            'company_id'        => $companyId,
            'financial_year_id' => $financialYearId,
            'order_serial'      => $orderInfo->order_serial,
            'order_number'      => $orderInfo->order_number,
            'account_id'        => $accountDetail['id'],
            'account_name'      => $accountDetail['name'],
            'account_city'      => $accountDetail['city'],
            'tax_type'          => $accountDetail['account_transaction_type'],
            'broker_id'         => $data['broker_id'],
            'broker_name'       => $brokerDetail['name'],
            'broker_city'       => $brokerDetail['city'],
            'destination_id'    => $destinationDetail['id'],
            'destination_name'  => $destinationDetail['name'],
            'contract_number'   => $data['contract_number'],
            'delivery_days'     => $data['delivery_days'],
            'order_date'        => $data['order_date'],
            'due_date'          => $data['due_date'],
            'remarks'           => $data['remarks'],
            'order_status'      => PurchaseOrder::OPEN,
        ];
        $orderItems = [];

        foreach ($data['items'] as $key => $item) {

            $itemDetail         = $this->lookupService->getItemData($companyId, $item['item_id']);
            $conditionDetail    = $this->lookupService->getConditionData($companyId, $item['condition_id']);

            $igstPercent = 0;
            $cgstPercent = 0;
            $sgstPercent = 0;

            if ($accountType === PurchaseOrder::TAX_LOCAL) {
                $cgstPercent = $itemDetail['cgst'];
                $sgstPercent = $itemDetail['sgst'];
            } else {
                $igstPercent = $itemDetail['igst'];
            }

            $taxDetails = TaxHelper::calculateInclusiveRate(
                rate        : $item['rate'],
                cgstPercent : $cgstPercent,
                sgstPercent : $sgstPercent,
                igstPercent : $igstPercent,
                accountType : $accountType,
                quantity    : $item['quantity'],
            );

            $orderItems[] = [
                'item_id'           =>  $item['item_id'],
                'item_name'         =>  $itemDetail['name'],
                'unit_name'         =>  $itemDetail['unit_name'],
                'hsn_sac_code'      =>  $itemDetail['hsn_sac_code'],
                'condition_id'      =>  $conditionDetail['id'],
                'condition_name'    =>  $conditionDetail['name'],
                'ordered_qty'       =>  $item['quantity'],
                'received_qty'      =>  0,
                'remaining_qty'     =>  $item['quantity'],
                'rate'              =>  $taxDetails['rate'],
                'inclusive_rate'    =>  $taxDetails['inclusive_rate'],
                'taxable_amount'    =>  $taxDetails['taxable_amount'],
                'cgst_rate'         =>  $cgstPercent,
                'sgst_rate'         =>  $sgstPercent,
                'igst_rate'         =>  $igstPercent,
                'cgst_amount'       =>  $taxDetails['cgst_amount'],
                'sgst_amount'       =>  $taxDetails['sgst_amount'],
                'igst_amount'       =>  $taxDetails['igst_amount'],
                'tax_amount'        =>  $taxDetails['tax_amount'],
                'amount'            =>  $taxDetails['amount'],
                'net_amount'        =>  $taxDetails['total_amount'],
            ];

            

            $grandTotal    += $taxDetails['total_amount'];
            $totalTax      += $taxDetails['tax_amount'];
            $totalQuantity += $item['quantity'];
            $subTotal      += $taxDetails['amount'];
        }

        // dd($orderItems);
        $orderData['grand_total']    = $grandTotal;
        $orderData['total_tax']      = $totalTax;
        $orderData['total_quantity'] = $totalQuantity;
        $orderData['sub_total']      = $subTotal;

        return [$orderData, $orderItems];
    }

    public function updatePurchaseOrder(int $orderId, array $data, int $companyId, int $financialYearId)
    {
        return DB::transaction(function () use ($orderId, $data, $companyId, $financialYearId) {

            [$orderData, $orderItems] = $this->prepareOrderData($data, $companyId, $financialYearId);

            $purchaseOrder = PurchaseOrder::findOrFail($orderId);
            $purchaseOrder->update($orderData);

            // Update items
            $existingItemIds = collect($orderItems)->pluck('item_id')->toArray();
            PurchaseOrderDetail::where('purchase_order_id', $orderId)
                ->whereNotIn('item_id', $existingItemIds)
                ->delete(); // delete removed items

            foreach ($orderItems as &$item) {
                $item['purchase_order_id'] = $orderId;
            }

            // Upsert items (insert new or update existing)
            PurchaseOrderDetail::upsert(
                $orderItems,
                ['purchase_order_id', 'item_id'], // unique keys
                ['ordered_qty', 'rate', 'inclusive_rate', 'amount', 'net_amount', 'taxable_amount', 'tax_amount'] // columns to update
            );

            return $purchaseOrder->load('details');
        });
    }

    public function list(int $companyId,int $financialYearId, Request $request)
    {
        $filters = request()->only([
            'po_id', 
            'account_id', 
            'broker_id', 
            'item_id', 
            'destination_id'
        ]);
        
        $data = $this->purchaseOrderRepo->query()
            ->with([
                'creator:id,name',
                'updater:id,name',
                'details' // relation to filter item
            ])
            ->where([
                'company_id' => $companyId,
                'financial_year_id' => $financialYearId
            ])
            // Filter by PO number
            ->when(!empty($filters['po_id']), function ($query) use ($filters) {
                $query->where('id', $filters['po_id']);
            })
            // Filter by Account
            ->when(!empty($filters['account_id']), function ($query) use ($filters) {
                $query->where('account_id', $filters['account_id']);
            })
            // Filter by Broker
            ->when(!empty($filters['broker_id']), function ($query) use ($filters) {
                $query->where('broker_id', $filters['broker_id']);
            })
            // Filter by Destination
            ->when(!empty($filters['destination_id']), function ($query) use ($filters) {
                $query->where('destination_id', $filters['destination_id']);
            })
            // Filter by Item ID in details (one-to-many)
            ->when(!empty($filters['item_id']), function ($query) use ($filters) {
                $query->whereHas('details', function ($q) use ($filters) {
                    $q->where('item_id', $filters['item_id']);
                });
            })
            ->get();
        

        return $this->dataTable->getData($data);

    }

    public function getOrdersSerial($companyId, $financialYearId)
    {
        return $this->purchaseOrderRepo->query()->where(['company_id' =>  $companyId, 'financial_year_id'=> $financialYearId])->get(['order_serial', 'id']);
    }
}

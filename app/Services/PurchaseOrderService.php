<?php

namespace App\Services;

use App\DTOs\PurchaseOrderNumberDTO;
use App\Helpers\TaxHelper;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Repositories\PurchaseOrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PurchaseOrderService
{
    protected VoucherService $voucherService;
    protected PurchaseOrderRepository $purchaseOrderRepo;
    protected LookupService $lookupService;

    public function __construct(VoucherService $voucherService, PurchaseOrderRepository $purchaseOrderRepo, LookupService $lookupService)
    {
        $this->voucherService = $voucherService;
        $this->lookupService = $lookupService;
        $this->purchaseOrderRepo = $purchaseOrderRepo;
        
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


    public function prepareOrderData($data, $companyId, $financialYearId): array
    {
        $accountDetail  =  $this->lookupService->getAccount($companyId, $data['account_id']);

        $orderInfo = $this->getNextVoucherNumber(companyId: $companyId, financialYearId: $financialYearId);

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
            // 'account_name'      => $accountDetail['name'],
            // 'account_city'      => $accountDetail['city'],
            'tax_type'          => $accountDetail['account_transaction_type'],
            'broker_id'         => $data['broker_id'],
            // 'broker_name'       => $brokerDetail['name'],
            // 'broker_city'       => $brokerDetail['city'],
            'destination_id'    => $data['destination_id'],
            // 'destination_name'  => $destinationDetail['name'],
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
            // $conditionDetail    = $this->lookupService->getConditionData($companyId, $item['condition_id']);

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
                rate: $item['rate'],
                cgstPercent: $cgstPercent,
                sgstPercent: $sgstPercent,
                igstPercent: $igstPercent,
                accountType: $accountType,
                quantity: $item['quantity'],
            );

            $orderItems[] = [
                'item_id'           =>  $item['item_id'],
                // 'item_name'         =>  $itemDetail['name'],
                // 'unit_name'         =>  $itemDetail['unit_name'],
                // 'hsn_sac_code'      =>  $itemDetail['hsn_sac_code'],
                'condition_id'      =>  $item['condition_id'],
                // 'condition_name'    =>  $conditionDetail['name'],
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

    public function list(int $companyId, int $financialYearId, Request $request)
    {
        $filters = $request->only(['po_id','account_id','broker_id','item_id','destination_id']);
        $mainSelect = ['id','order_serial','account_id','broker_id','destination_id','contract_number','order_date','due_date','status','updated_by','created_by'];
        $detailsSelect = ['purchase_order_id','item_id','ordered_qty','received_qty','remaining_qty','rate','inclusive_rate'];
        $query = $this->getFilteredQuery($companyId, $financialYearId, $filters, $mainSelect, $detailsSelect);
        
        $user = Auth::user();

        return DataTables::of($query)
            ->addColumn('can', function () use ($user) {
                /** @var \App\Models\User $user */
                return [
                    'update' => $user->can('purchase_order.update'),
                    'view'   => $user->can('purchase_order.view'),
                    'delete' => $user->can('purchase_order.delete'),
                ];
            })
        ->make(true);
    }
    

    public function getOrdersSerial($companyId, $financialYearId)
    {
        return $this->purchaseOrderRepo->query()->where(['company_id' =>  $companyId, 'financial_year_id' => $financialYearId])->orderBy('id','desc')->get(['order_serial', 'id']);
    }

    public function getFilteredQuery(
        int $companyId,
        int $financialYearId,
        array $filters,
        array $mainSelect = ['*'],
        array $detailsSelect = ['*'] 
    )
    {
        return $this->purchaseOrderRepo->query()
            ->with([
                'creator:id,name',
                'updater:id,name',
                'deleter:id,name',
                'account:id,name,city',
                'broker:id,name,city',
                'destination:id,name',
                'details' => function ($q) use ($detailsSelect) {
                    $q->select($detailsSelect);
                },
                'details.item:id,name,unit_id',
                'details.unit:id,name',
                'details.condition:id,name'
            ])
            ->where([
                'company_id' => $companyId,
                'financial_year_id' => $financialYearId
            ])
            ->when(!empty($filters['po_id']), fn($q) => $q->where('id', $filters['po_id']))
            ->when(!empty($filters['account_id']), fn($q) => $q->where('account_id', $filters['account_id']))
            ->when(!empty($filters['broker_id']), fn($q) => $q->where('broker_id', $filters['broker_id']))
            ->when(!empty($filters['destination_id']), fn($q) => $q->where('destination_id', $filters['destination_id']))
            ->when(!empty($filters['item_id']), fn($q) => $q->whereHas('details', fn($d) => $d->where('item_id', $filters['item_id'])))
            ->when(!empty($filters['condition_id']), fn($q) => $q->whereHas('details', fn($d) => $d->where('condition_id', $filters['condition_id'])))
            ->select($mainSelect);
    }

    public function getEditData(int $purchaseOrderId, int $companyId, int $financialYearId)
    {
        return $this->purchaseOrderRepo->query()
            ->where('id', $purchaseOrderId)
            ->where('company_id', $companyId)
            ->where('financial_year_id', $financialYearId)
            ->first();
    }
}

<?php

namespace App\Services\DataTables;

use App\Helpers\DateHelper;
use App\Helpers\NumberHelper;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class PurchaseOrderDataTable
{
    public function getData($query): JsonResponse
    {
        return DataTables::of($query)
            ->addColumn('check_box', function ($row) {
                return '<input type="checkbox"  class="checkbox form-check-input row-select" autocomplete="off" value='. e($row->id) .'>';
            })
            ->editColumn('order_serial', function ($row) {
                return $row->order_serial;
            })
            ->editColumn(
                'status',fn($row) =>$row->status ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-danger">Inactive</span>'
            )
            ->editColumn('order_date', function ($row) { return $row->order_date ? DateHelper::formatDate($row->order_date) : '--';
            })
            // ->editColumn('account_name', fn($row) => $row->account_name . ($row->account_city ? " ({$row->account_city})" : ''))
            // ->editColumn('broker_name', fn($row) => $row->broker_name . ($row->broker_city ? " ({$row->broker_city})" : ''))
            ->editColumn('account_name', function ($row) {
                return '
                    <div class="d-flex flex-column">
                        <span class=" text-dark">' . e(Str::limit($row->account_name, 40)) . '</span>
                        ' . ($row->account_city
                    ? '<span class="text-muted fst-italic" style="font-size: 12px;">
                                <i class="fa fa-map-marker-alt me-1 text-primary "></i>' . e($row->account_city) . '
                               </span>'
                    : ''
                ) . '
                    </div>
                ';
            })
            ->editColumn('broker_name', function ($row) {
                return '
                    <div class="d-flex flex-column">
                        <span class=" text-dark">' . e(Str::limit($row->broker_name, 40)) . '</span>
                        ' . ($row->broker_city
                    ? '<span class="text-muted" style="font-size: 12px;">
                                <i class="fa fa-map-marker-alt me-1 text-primary"></i>' . e($row->broker_city) . '
                               </span>'
                    : ''
                ) . '
                    </div>
                ';
            })
            ->editColumn('due_date', function ($row) {
                if (!$row->due_date) {
                    return '--';
                }

                $dueDate = strtotime($row->due_date);
                $today = strtotime(date('Y-m-d'));

                $class = $dueDate < $today ? 'text-danger fw-bold' : '';

                return '<span class="' . $class . '">' . DateHelper::formatDate($row->due_date) . '</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })

            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            ->addColumn('ordered_qty_value', function ($row) {
                return $row->details->sum('ordered_qty');
            })
            ->addColumn('remaining_qty_value', function ($row) {
                return $row->details->sum('remaining_qty');
            })
            ->addColumn('received_qty_value', function ($row) {
                return $row->details->sum('received_qty');
            })
            ->addColumn('ordered_qty', function ($row) {
                if ($row->details->isEmpty()) {
                    return '--';
                }

                $details = $row->details;


                if ($details->count() === 1) {
                    $singleOrderQty = NumberHelper::indianFormat($details->first()->ordered_qty);
                    return '<span class=" me-5">' . e($singleOrderQty) . '</span>';
                }

                $html = '<div class="d-flex flex-column gap-1 align-items-end text-end me-5">';
                foreach ($details as $index => $detail) {
                    $num = $index + 1;
                    $html .= '
                        <div class="d-flex align-items-center justify-content-end">
                            <span class="text-muted me-2">&bull;</span>
                            <span class="">' . e(NumberHelper::indianFormat($detail->ordered_qty, 3)) . '</span>
                        </div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->addColumn('remaining_qty', function ($row) {
                if ($row->details->isEmpty()) {
                    return '--';
                }

                $details = $row->details;


                if ($details->count() === 1) {
                    $singleOrderQty = NumberHelper::indianFormat($details->first()->remaining_qty);
                    return '<span class=" me-5">' . e($singleOrderQty) . '</span>';
                }

                $html = '<div class="d-flex flex-column gap-1 align-items-end text-end me-5">';
                foreach ($details as $index => $detail) {
                    $num = $index + 1;
                    $html .= '
                        <div class="d-flex align-items-center justify-content-end">
                            <span class="text-muted me-2">&bull;</span>
                            <span class="">' . e(NumberHelper::indianFormat($detail->remaining_qty, 3)) . '</span>
                        </div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->addColumn('received_qty', function ($row) {
                if ($row->details->isEmpty()) {
                    return '--';
                }

                $details = $row->details;


                if ($details->count() === 1) {
                    $singleOrderQty = NumberHelper::indianFormat($details->first()->received_qty);
                    return '<span class=" me-5">' . e($singleOrderQty) . '</span>';
                }

                $html = '<div class="d-flex flex-column gap-1 align-items-end text-end me-5">';
                foreach ($details as $index => $detail) {
                    $num = $index + 1;
                    $html .= '
                        <div class="d-flex align-items-center justify-content-end">
                            <span class="text-muted me-2">&bull;</span>
                            <span class="">' . e(NumberHelper::indianFormat($detail->received_qty, 3)) . '</span>
                        </div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->addColumn('item_name', function ($row) {
                if ($row->details->isEmpty()) {
                    return '--';
                }

                $details = $row->details;

                if ($details->count() === 1) {
                    return '<span class="">' . e($details->first()->item_name) . '</span>';
                }

                $html = '<div class="d-flex flex-column gap-1">';
                foreach ($details as $index => $detail) {
                    $num = $index + 1;
                    $html .= '
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-2">&bull;</span>
                            <span class="">' . e($detail->item_name) . '</span>
                        </div>';
                }
                $html .= '</div>';

                return $html;
            })
            ->addColumn('unit_name', function ($row) {
                if ($row->details->isEmpty()) {
                    return '--';
                }

                $details = $row->details;

                if ($details->count() === 1) {
                    return '<span class="">' . e($details->first()->unit_name) . '</span>';
                }

                $html = '<div class="d-flex flex-column gap-1">';
                foreach ($details as $index => $detail) {
                    $num = $index + 1;
                    $html .= '
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-2">&bull;</span>
                            <span class="">' . e($detail->unit_name) . '</span>
                        </div>';
                }
                $html .= '</div>';

                return $html;
            })
            ->addColumn('updated_by', function ($row) {
                return $row->updater?->name ?? '--';
            })
            ->addColumn('deleted_by', function ($row) {
                return $row->deleter?->name ?? '--';
            })
            ->addColumn('action', function ($row) {
                $buttons = '<div class="d-flex align-items-center justify-content-center gap-1">';

                // Edit button (only if not deleted and user has permission)
                if (!$row->deleted_at && auth()->user()->can('account.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="erp-btn-icon erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
                                    title="Edit">
                                <i class="icon-base text-warning ti tabler-edit"></i>
                             </span>';
                }

                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('account.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                class="erp-btn-icon erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
                                title="View">
                             <i class="icon-base text-primary ti tabler-eye"></i>
                          </span>';
                }

                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('account.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="erp-btn-icon erp-btn-icon btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                    title="Restore">
                                <i class="icon-base text-success ti tabler-restore"></i>
                             </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('account.delete')) {
                    // Active → show Delete button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="erp-btn-icon erp-btn-icon btn btn-label-danger btn-icon waves-effect delete-record"
                                    title="Delete">
                                <i class="icon-base text-danger ti tabler-trash"></i>
                             </span>';
                }

                $buttons .= '</div>';

                return $buttons;
            })
            ->rawColumns(['action', 'status', 'check_box', 'ordered_qty', 'received_qty', 'remaining_qty', 'due_date', 'account_name', 'broker_name','item_name','unit_name'])
            // ->addIndexColumn()
            ->make(true);
    }
}

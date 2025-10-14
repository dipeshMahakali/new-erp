<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class PurchaseOrderDataTable
{
    public function getData($query): JsonResponse
    {
        return DataTables::of($query)
            ->addColumn('check_box', function () {
                    return '<input type="checkbox" class="checkbox" autocomplete="off">';
                })
            ->editColumn('status', fn($row) =>
                $row->status
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-danger">Inactive</span>'
            )
            ->editColumn('order_date', function ($row) {
                return $row->order_date
                    ? date('d-m-Y', strtotime($row->order_date))
                    : '--';
            })
            ->editColumn('due_date', function ($row) {
                if (!$row->due_date) {
                    return '--';
                }
            
                $dueDate = strtotime($row->due_date);
                $today = strtotime(date('Y-m-d'));
            
                $class = $dueDate < $today ? 'text-danger fw-bold' : ''; // red and bold if past
            
                return '<span class="'.$class.'">'.date('d-m-Y', $dueDate).'</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            ->addColumn('ordered_qty', function ($row) {
                if ($row->details->isEmpty()) {
                    return '--';
                }
            
                $details = $row->details;
            
                
                if ($details->count() === 1) {
                    return '<span class="fw-semibold">' . e($details->first()->ordered_qty) . '</span>';
                }
                
                $html = '<div class="d-flex flex-column gap-1 align-items-end text-end">';
                foreach ($details as $index => $detail) {
                    $num = $index + 1;
                    $html .= '
                        <div class="d-flex align-items-center justify-content-end">
                            <span class="text-muted me-2">' . $num . ' ⇒</span>
                            <span class="fw-semibold">' . e($detail->ordered_qty) . '</span>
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
            ->rawColumns(['action','status','check_box','ordered_qty','due_date'])
            ->addIndexColumn()
            ->make(true);
    }
}

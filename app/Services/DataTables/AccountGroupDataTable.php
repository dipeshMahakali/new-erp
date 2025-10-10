<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class AccountGroupDataTable
{
    public function getData($query): JsonResponse
    {
        return DataTables::of($query)
        ->editColumn('type', function ($row) {
            $type = ucfirst($row->type);
        
            switch (strtolower($row->type)) {
                case 'asset':
                    $badgeClass = 'badge bg-label-primary';
                    break;
                case 'liability':
                    $badgeClass = 'badge bg-label-danger';
                    break;
                case 'expense':
                    $badgeClass = 'badge bg-label-warning';
                    break;
                case 'income':
                    $badgeClass = 'badge bg-label-success';
                    break;
                default:
                    $badgeClass = 'badge bg-label-secondary';
                    break;
            }
        
            return '<span class="' . $badgeClass . '">' . $type . '</span>';
        })
            ->editColumn('parent_group', function ($row) {
                return $row->parent->name ?? '<span class="badge bg-label-primary me-4 ms-0">Primary Group</span>';
            })
            ->editColumn('status', function ($row) {
                return $row->deleted_at ?  '<span class="badge bg-label-danger">Deleted</span>'
                    : '<span class="badge bg-label-success">Active</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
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
                if (!$row->deleted_at && auth()->user()->can('account_group.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
                                    title="Edit">
                                <i class="icon-base text-warning ti tabler-edit"></i>
                             </span>';
                }

                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('account_group.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
                                title="View">
                             <i class="icon-base text-primary ti tabler-eye"></i>
                          </span>';
                }

                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('account_group.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="erp-btn-icon btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                    title="Restore">
                                <i class="icon-base text-success ti tabler-restore"></i>
                             </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('account_group.delete')) {
                    // Active → show Delete button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="erp-btn-icon btn btn-label-danger btn-icon waves-effect delete-record"
                                    title="Delete">
                                <i class="icon-base text-danger ti tabler-trash"></i>
                             </span>';
                }

                $buttons .= '</div>';

                return $buttons;
            })
            ->rawColumns(['action','status','parent_group','type'])
            ->addIndexColumn()
            ->make(true);
    }
}

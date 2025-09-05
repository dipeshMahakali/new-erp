<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class TaxCategoryDataTable
{
    public function getData($query): JsonResponse
    {
        return DataTables::of($query)
            ->editColumn('type', function ($row) {
                return ucfirst($row->type); // goods -> Goods
            })
            ->editColumn('status', function ($row) {
                return $row->deleted_at ?  '<span class="badge bg-label-danger">Deleted</span>'
                    : '<span class="badge bg-label-success">Active</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            ->editColumn('zero_tax_type', function ($row) {
                return $row->zero_tax_type ? ucwords(str_replace('_', ' ', $row->zero_tax_type)) : '--';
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
                if (!$row->deleted_at && auth()->user()->can('tax_categories.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record"
                                    title="Edit">
                                <i class="icon-base text-warning ti tabler-edit"></i>
                             </span>';
                }

                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('tax_categories.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                class="btn btn-text-secondary rounded-pill waves-effect btn-icon view-record"
                                title="View">
                             <i class="icon-base text-primary ti tabler-eye"></i>
                          </span>';
                }

                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('tax_categories.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                    title="Restore">
                                <i class="icon-base text-success ti tabler-restore"></i>
                             </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('tax_categories.delete')) {
                    // Active → show Delete button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record"
                                    title="Delete">
                                <i class="icon-base text-danger ti tabler-trash"></i>
                             </span>';
                }

                $buttons .= '</div>';

                return $buttons;
            })
            ->rawColumns(['action','status'])
            ->addIndexColumn()
            ->make(true);
    }
}

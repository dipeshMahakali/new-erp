<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class DestinationDataTable
{
    public function getData($query): JsonResponse
    {
        return DataTables::of($query)
            ->editColumn(
                'status',
                fn($row) =>
                $row->status
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-danger">Inactive</span>'
            )
            ->addColumn('state_id', function ($row) {
                return $row->state?->name ?? '--';
            })
            ->addColumn('country_id', function ($row) {
                return $row->country?->name ?? '--';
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
                if (!$row->deleted_at && auth()->user()->can('destination.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
                                    title="Edit">
                                <i class="icon-base text-warning ti tabler-edit"></i>
                             </span>';
                }

                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('destination.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
                                title="View">
                             <i class="icon-base text-primary ti tabler-eye"></i>
                          </span>';
                }

                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('destination.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="erp-btn-icon btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                    title="Restore">
                                <i class="icon-base text-success ti tabler-restore"></i>
                             </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('destination.delete')) {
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
            ->rawColumns(['action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }
}

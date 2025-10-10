<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class DairyParameterDataTable
{
    public function getData($query): JsonResponse
    {
            $condition=[
                '1' => 'Condition 1',
                '2' => 'Condition 2',
                '3' => 'Condition 3',
                '4' => 'Condition 4',
                '5' => 'Condition 5',
                '6' => 'Condition 6',
                '7' => 'Condition 7',
                '8' => 'Condition 8',
                '9' => 'Condition 9',
                '10' => 'Condition 10',
                '11' => 'Condition 11',
                '12' => 'Condition 12',
            ];
            $element=[
                '1' => 'Element 1',
                '2' => 'Element 2',
                '3' => 'Element 3',
                '4' => 'Element 4',
                '5' => 'Element 5',
                '6' => 'Element 6',
                '7' => 'Element 7',
                '8' => 'Element 8',
                '9' => 'Element 9',
                '10' => 'Element 10',
                '11' => 'Element 11',
                '12' => 'Element 12',
            ];
        return DataTables::of($query)
            ->editColumn('condition_id', function ($row) use ($condition) {
                    // Check if bank_id exists in the array
                    return $condition[$row->condition_id] ?? 'Unknown Bank';
                })
            ->editColumn('element_id', function ($row) use ($element) {
                // Check if bank_id exists in the array
                return $element[$row->element_id] ?? 'Unknown Bank';
            })
            ->editColumn('status', fn($row) =>
            $row->status
                ? '<span class="badge bg-label-success">Active</span>'
                : '<span class="badge bg-label-danger">Inactive</span>'
                )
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
                if (!$row->deleted_at && auth()->user()->can('dairy_parameter.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
                                    title="Edit">
                                <i class="icon-base text-warning ti tabler-edit"></i>
                             </span>';
                }

                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('dairy_parameter.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
                                title="View">
                             <i class="icon-base text-primary ti tabler-eye"></i>
                          </span>';
                }

                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('dairy_parameter.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="erp-btn-icon btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                    title="Restore">
                                <i class="icon-base text-success ti tabler-restore"></i>
                             </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('dairy_parameter.delete')) {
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
            ->rawColumns(['action','status'])
            ->addIndexColumn()
            ->make(true);
    }
}

<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class BankConfigurationDataTable
{
  public function getData($query): JsonResponse
  {
    $bankName = config('constants.bank_name');
    $rtgsName = config('constants.rtgs_name');
    $chequeName = config('constants.cheque_name');
    // dd($bankName);
    return DataTables::of($query)
      ->editColumn('bank_id', function ($row) use ($bankName) {
        // Check if bank_id exists in the array
        return $bankName[$row->bank_id] ?? 'Unknown Bank';
      })
      ->editColumn('rtgs_id', function ($row) use ($rtgsName) {
        // Check if bank_id exists in the array
        return $rtgsName[$row->rtgs_id] ?? 'Unknown Bank';
      })
      ->editColumn('cheque_id', function ($row) use ($chequeName) {
        // Check if bank_id exists in the array
        return $chequeName[$row->cheque_id] ?? 'Unknown Bank';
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
        if (!$row->deleted_at && auth()->user()->can('bank_configuration.update')) {
          $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="erp-btn-icon btn btn-label-warning btn-icon waves-effect edit-record"
                                    title="Edit">
                                <i class="icon-base text-warning ti tabler-edit"></i>
                             </span>';
        }

        // View button (optional permission)
        if (!$row->deleted_at && auth()->user()->can('bank_configuration.view')) {
          $buttons .= '<span data-uuid="' . $row->uuid . '"
                                class="erp-btn-icon btn btn-label-primary btn-icon waves-effect view-record"
                                title="View">
                             <i class="icon-base text-primary ti tabler-eye"></i>
                          </span>';
        }

        // Delete or Restore button
        if ($row->deleted_at && auth()->user()->can('bank_configuration.delete')) {
          // Soft-deleted → show Restore button
          $buttons .= '<span data-uuid="' . $row->uuid . '"
                                    class="erp-btn-icon btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                    title="Restore">
                                <i class="icon-base text-success ti tabler-restore"></i>
                             </span>';
        } elseif (!$row->deleted_at && auth()->user()->can('bank_configuration.delete')) {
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

<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class BankConfigurationDataTable
{
  public function getData($query): JsonResponse
  {
    $bankName = ['5'=>'Hdfc Bank','6'=>'Axis Bank','7'=>'BOB Bank','8'=>'SBI Bank'];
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
          $buttons = $this->actionButtons();
          return view('components.datatable.action-buttons', [
              'row' => $row,
              'buttons' => $buttons
          ])->render();
      })
      ->rawColumns(['action', 'status'])
      ->addIndexColumn()
      ->make(true);
  }
  
    private function actionButtons(){
        return  [
            [
                'type' => 'edit',
                'permission' => 'bank_configuration.update',
                'title' => 'Edit',
                'icon' => 'ti tabler-edit',
                'class' => 'btn-label-warning',
            ],
            [
                'type' => 'view',
                'permission' => 'bank_configuration.view',
                'title' => 'View',
                'icon' => 'ti tabler-eye',
                'class' => 'btn-label-primary',
            ],
            [
                'type' => 'delete',
                'permission' => 'bank_configuration.delete',
                'title' => 'Delete',
                'icon' => 'ti tabler-trash',
                'class' => 'btn-label-danger',
                'show_if_deleted' => false,
            ],
        ];
    }

}

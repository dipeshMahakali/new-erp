<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class PurchaseTypeDataTable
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
            ->addColumn('specify_account', function ($row) {
                return $row->specifyAccount->name ?? '-';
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
                'permission' => 'purchase_type.update',
                'title' => 'Edit',
                'icon' => 'ti tabler-edit',
                'class' => 'btn-label-warning',
            ],
            [
                'type' => 'view',
                'permission' => 'purchase_type.view',
                'title' => 'View',
                'icon' => 'ti tabler-eye',
                'class' => 'btn-label-primary',
            ],
            [
                'type' => 'delete',
                'permission' => 'purchase_type.delete',
                'title' => 'Delete',
                'icon' => 'ti tabler-trash',
                'class' => 'btn-label-danger',
                'show_if_deleted' => false,
            ],
        ];
    }
    
}

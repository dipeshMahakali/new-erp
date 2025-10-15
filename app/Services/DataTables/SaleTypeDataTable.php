<?php

namespace App\Services\DataTables;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;

class SaleTypeDataTable
{
    public function getData($query): JsonResponse
    {
        return DataTables::of($query)
            ->editColumn('status', fn($row) =>
                $row->status
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-danger">Inactive</span>'
            )
            ->addColumn('under_group', function ($row) {
                return $row->accountGroup?->name ?? '--';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            ->addColumn('type_of_dealer', function ($row) {
                $type = $row?->taxDetail?->type_of_dealer;
                return $type ? ucfirst(strtolower($type)) : '--';
            })            
            ->addColumn('balance_in_dr', function ($row) {
                $balance = ' ';
                if($row?->currentYearBalance?->opening_type == 'D'){
                    $balance = $row?->currentYearBalance?->opening_balance ?? ' ';
                }
                return $balance == 0 ? '' : $balance;
            })
            ->addColumn('balance_in_cr', function ($row) {
                $balance = '';
                if($row?->currentYearBalance?->opening_type == 'C'){
                    $balance = $row?->currentYearBalance?->opening_balance ?? '';
                }
                return $balance == 0 ? '' : $balance;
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
            ->rawColumns(['action','status'])
            ->addIndexColumn()
            ->make(true);
    }

    private function actionButtons(){
        return  [
            [
                'type' => 'edit',
                'permission' => 'sale_type.update',
                'title' => 'Edit',
                'icon' => 'ti tabler-edit',
                'class' => 'btn-label-warning',
            ],
            [
                'type' => 'view',
                'permission' => 'sale_type.view',
                'title' => 'View',
                'icon' => 'ti tabler-eye',
                'class' => 'btn-label-primary',
            ],
            [
                'type' => 'delete',
                'permission' => 'sale_type.delete',
                'title' => 'Delete',
                'icon' => 'ti tabler-trash',
                'class' => 'btn-label-danger',
                'show_if_deleted' => false,
            ],
        ];
    }
    
}

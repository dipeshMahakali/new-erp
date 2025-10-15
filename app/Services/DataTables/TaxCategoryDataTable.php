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
            ->editColumn('status', fn($row) =>
                $row->status
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-danger">Inactive</span>'
            )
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
                'permission' => 'tax_category.update',
                'title' => 'Edit',
                'icon' => 'ti tabler-edit',
                'class' => 'btn-label-warning',
            ],
            [
                'type' => 'view',
                'permission' => 'tax_category.view',
                'title' => 'View',
                'icon' => 'ti tabler-eye',
                'class' => 'btn-label-primary',
            ],
            [
                'type' => 'delete',
                'permission' => 'tax_category.delete',
                'title' => 'Delete',
                'icon' => 'ti tabler-trash',
                'class' => 'btn-label-danger',
                'show_if_deleted' => false,
            ],
        ];
    }
    
}

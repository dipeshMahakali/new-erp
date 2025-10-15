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
                'permission' => 'dairy_parameter.update',
                'title' => 'Edit',
                'icon' => 'ti tabler-edit',
                'class' => 'btn-label-warning',
            ],
            [
                'type' => 'view',
                'permission' => 'dairy_parameter.view',
                'title' => 'View',
                'icon' => 'ti tabler-eye',
                'class' => 'btn-label-primary',
            ],
            [
                'type' => 'delete',
                'permission' => 'dairy_parameter.delete',
                'title' => 'Delete',
                'icon' => 'ti tabler-trash',
                'class' => 'btn-label-danger',
                'show_if_deleted' => false,
            ],
        ];
    }

}

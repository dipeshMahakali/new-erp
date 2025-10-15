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
                $buttons = $this->actionButtons();
                return view('components.datatable.action-buttons', [
                    'row' => $row,
                    'buttons' => $buttons
                ])->render();
            })
            ->rawColumns(['action','status','parent_group','type'])
            ->addIndexColumn()
            ->make(true);
    }

    private function actionButtons(){
        return  [
            [
                'type' => 'edit',
                'permission' => 'account_group.update',
                'title' => 'Edit',
                'icon' => 'ti tabler-edit',
                'class' => 'btn-label-warning',
            ],
            [
                'type' => 'view',
                'permission' => 'account_group.view',
                'title' => 'View',
                'icon' => 'ti tabler-eye',
                'class' => 'btn-label-primary',
            ],
            [
                'type' => 'delete',
                'permission' => 'account_group.delete',
                'title' => 'Delete',
                'icon' => 'ti tabler-trash',
                'class' => 'btn-label-danger',
                'show_if_deleted' => false,
            ],
        ];
    }
    
}

<?php

namespace App\DataTables;

use App\Models\AccountGroup;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;

class AccountGroupDataTable extends DataTable
{

    /**
     * Build DataTable class.
     */
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="row-checkbox" value="' . $row->id . '">';
            })
            ->editColumn('type', function ($row) {
                return ucfirst($row->type);
            })
            ->editColumn('is_system', function ($row) {
                return $row->is_system
                    ? '<span class="badge bg-label-info">System</span>'
                    : '<span class="badge bg-label-secondary">Custom</span>';
            })
            ->editColumn('status', function ($row) {
                return $row->status
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-danger">Inactive</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator?->name ?? '--';
            })
            ->addColumn('updated_by', function ($row) {
                return $row->updater?->name ?? '--';
            })
            ->addColumn('action', function ($row) {
                return '
            <div class="d-flex align-items-center justify-content-center gap-2">
                <span data-uuid="' . $row->uuid . '" class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record">
                    <i class="icon-base text-warning ti tabler-edit"></i>
                </span>
                <span data-uuid="' . $row->uuid . '" class="btn btn-text-secondary rounded-pill waves-effect btn-icon view-record">
                    <i class="icon-base text-primary ti tabler-eye"></i>
                </span>
                <span data-uuid="' . $row->uuid . '" class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record">
                    <i class="icon-base text-danger ti tabler-trash"></i>
                </span>
            </div>';
            })
            ->rawColumns(['checkbox', 'is_system', 'status', 'action']);
    }


    /**
     * Get query source of dataTable.
     */
    public function query(AccountGroup $model)
    {
        // eager load creator, updater, deleter for performance
        return $model->newQuery()
            ->with([
                'creator',
                'updater'
                // , 'deleter'
            ])
            ->where('company_id', session('company_id'))
            ->whereNull('deleted_at');
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('account-group-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('<"datatable-header d-flex justify-content-between align-items-center mb-3"lf>rt<"datatable-footer d-flex justify-content-between align-items-center mt-3"ipB>')
            ->parameters([
                'responsive' => true,
                'autoWidth' => false,
                'deferRender' => true,
                'scrollY' => "400px",
                'stateSave' => true,
                'scrollX' => true,
                'pagingType' => 'full_numbers',
            ])
            ->orderBy(1);
    }

    /**
     * Define table columns.
     */
    protected function getColumns()
    {
        return [
            'checkbox' => [
                'title' => '<input type="checkbox" id="select-all">',
                'className' => 'text-center',
                'orderable' => false,
                'searchable' => false,
                'exportable' => false,
                'printable' => false,
                'width' => '5%',
            ],
            'DT_RowIndex' => [
                'title' => 'Sr. No',
                'className' => 'text-center',
                'orderable' => false,
                'searchable' => false,
            ],
            'name' => [
                'title' => 'Name',
                'width' => '35%',
                'className' => 'text-wrap lh-base'
            ],
            'type' => [
                'title' => 'Type',
                'className' => 'text-center',
            ],
            'created_by' => [
                'title' => 'Created By',
                'className' => 'text-center',
            ],
            'updated_by' => [
                'title' => 'Updated By',
                'className' => 'text-center',
            ],
            'action' => [
                'title' => 'Action',
                'width' => '12%',
                'className' => 'text-center',
                'orderable' => false,
                'searchable' => false,
            ],
        ];
    }


    protected function filename(): string
    {
        return 'AccountGroup_' . date('YmdHis');
    }
}

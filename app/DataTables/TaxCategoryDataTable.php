<?php

namespace App\DataTables;

use App\Models\TaxCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Services\DataTable;

class TaxCategoryDataTable extends DataTable
{

    protected string $tableKey = 'tax_categories_table';

    /**
     * Build DataTable class.
     */
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('type', function ($row) {
                return ucfirst($row->type); // goods -> Goods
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
                if (!$row->deleted_at && auth()->user()->can('tax_categories.update')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '"
                                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record"
                                        title="Edit">
                                    <i class="icon-base text-warning ti tabler-edit"></i>
                                 </span>';
                }
            
                // View button (optional permission)
                if (!$row->deleted_at && auth()->user()->can('tax_categories.view')) {
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                    class="btn btn-text-secondary rounded-pill waves-effect btn-icon view-record"
                                    title="View">
                                 <i class="icon-base text-primary ti tabler-eye"></i>
                              </span>';
                }
            
                // Delete or Restore button
                if ($row->deleted_at && auth()->user()->can('tax_categories.delete')) {
                    // Soft-deleted → show Restore button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon restore-record"
                                        title="Restore">
                                    <i class="icon-base text-success ti tabler-restore"></i>
                                 </span>';
                } elseif (!$row->deleted_at && auth()->user()->can('tax_categories.delete')) {
                    // Active → show Delete button
                    $buttons .= '<span data-uuid="' . $row->uuid . '" 
                                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record"
                                        title="Delete">
                                    <i class="icon-base text-danger ti tabler-trash"></i>
                                 </span>';
                }
            
                $buttons .= '</div>';
            
                return $buttons;
            })
            

            ->rawColumns(['is_system', 'status', 'action']);
    }

    /**
     * Get query source of dataTable.
     */
    public function query(TaxCategory $model)
    {
        // eager load creator, updater, deleter for performance
        return $model->newQuery()->withTrashed()
            ->with([
                'creator',
                'updater'
                // , 'deleter'
            ])
            ->where('company_id', session('company_id'));
        // ->whereNull('deleted_at');
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('tax-categories-table')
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
            'DT_RowIndex' => [
                'title' => 'Sr. No',
                'className' => 'text-center',
                'orderable' => false,
                'searchable' => false,
            ],
            'action' => [
                'title' => 'Action',
                'width' => '5%',
                'className' => 'text-center',
                'orderable' => false,
                'searchable' => false,
            ],
            'name' => [
                'title' => 'Name',
                'width' => '25%',
                'className' => 'text-wrap lh-base'
            ],
            'type' => [
                'title' => 'Type',
                'className' => 'text-center',
            ],
            // 'is_system' => [
            //     'title' => 'System',
            //     'className' => 'text-center',
            // ],
            // 'status' => [
            //     'title' => 'Status',
            //     'className' => 'text-center',
            // ],
            'igst' => [
                'title' => 'IGST',
                'className' => 'text-center',
            ],
            'cgst' => [
                'title' => 'CGST',
                'className' => 'text-center',
            ],
            'sgst' => [
                'title' => 'SGST',
                'className' => 'text-center',
            ],
            'status' => [
                'title' => 'Status',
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

            'deleted_by' => [
                'title' => 'Deleted By',
                'className' => 'text-center',
            ],

        ];
    }

    protected function filename(): string
    {
        return 'TaxCategories_' . date('YmdHis');
    }
}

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
            // ->addColumn('deleted_by', function ($row) {
            //     return $row->deleter?->name ?? '--';
            // })
            ->addColumn('action', function ($row) {
                return '
                <div class="d-flex align-items-center justify-content-center gap-2">

                    <!-- Edit -->
                    <span data-uuid="' . $row->uuid . '" 
                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record">
                        <i class="icon-base text-warning ti tabler-edit"></i>
                    </span>

                    <!-- View -->
                    <span data-uuid="' . $row->uuid . '" 
                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon view-record">
                        <i class="icon-base text-primary ti tabler-eye"></i>
                    </span>

                    <!-- Delete -->
                    <span data-uuid="' . $row->uuid . '" 
                        class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record">
                        <i class="icon-base text-danger ti tabler-trash"></i>
                    </span>

                </div>';
            })->filter(function ($query) {
                // Tax Category filter
                if (request()->filled('tax_category')) {
                    session([$this->tableKey.'.tax_category' => request('tax_category')]);
                    $query->where('id', request('tax_category'));
                }

                // Type filter
                if (request()->filled('type')) {
                    session([$this->tableKey.'.type' => request('type')]);
                    $query->where('type', request('type'));
                }
            })
            ->rawColumns(['is_system', 'status', 'action']);
    }

    /**
     * Get query source of dataTable.
     */
    public function query(TaxCategory $model)
    {
        // eager load creator, updater, deleter for performance
        return $model->newQuery()
            ->with(['creator', 'updater'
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
            'name' => [
                'title' => 'Name',
                'width' => '35%',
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
            'created_by' => [
                'title' => 'Created By',
                'className' => 'text-center',
            ],
            'updated_by' => [
                'title' => 'Updated By',
                'className' => 'text-center',
            ],
            // 'deleted_by' => [
            //     'title' => 'Deleted By',
            //     'className' => 'text-center',
            // ],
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
        return 'TaxCategories_' . date('YmdHis');
    }

    public function get(Request $request)
    {
        $query = TaxCategory::query()
            ->where('company_id', session('company_id'));

            return DataTables::of($query)
    // ->filter(function ($query) use ($request) {
    //     // Dropdown filter
    //     if ($request->has('status') && $request->status !== '') {
    //         $query->where('status', $request->status);
    //     }

    //     // Global search (DataTables search box)
    //     if ($request->has('search') && $request->search['value'] != '') {

    //         $search = $request->search['value'];
    //         dd($search);
    //         $query->where(function ($q) use ($search) {
    //             $q->where('name', 'like', "%{$search}%")
    //               ->orWhere('status', 'like', "%{$search}%");
    //         });
    //     }
    // })
    ->editColumn('created_at', fn($row) => $row->created_at?->format('d-m-Y'))
    ->make(true);

        
    }
}

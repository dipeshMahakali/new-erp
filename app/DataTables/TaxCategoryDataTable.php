<?php
namespace App\DataTables;

use App\Models\TaxCategory;

use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;


class TaxCategoryDataTable extends DataTable
{
    /**
     * Build DataTable class.
     */
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('type', function ($row) {
                return ucfirst($row->type); // goods -> Goods, services -> Services
            })
            ->editColumn('is_system', function ($row) {
                return $row->is_system ? '<span class="badge bg-info">System</span>' : '<span class="badge bg-secondary">Custom</span>';
            })
            ->editColumn('status', function ($row) {
                return $row->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function ($row) {
                return '
                    <div class="d-flex align-items-center">
                        <a href="javascript:;" 
                           data-id="'.$row->uuid.'" 
                           class="btn btn-text-secondary rounded-pill waves-effect btn-icon delete-record">
                            <i class="icon-base text-danger ti tabler-trash"></i>
                        </a>
                        
                        <a href="'.route('tax-category.edit', $row->uuid).'" 
                           class="btn btn-text-secondary rounded-pill waves-effect btn-icon edit-record">
                            <i class="icon-base ti text-primary tabler-eye"></i>
                        </a>
                      
                    </div>
                ';
            })
            ->rawColumns(['is_system', 'status', 'action']);
            
    }

    /**
     * Get query source of dataTable.
     */
    public function query(TaxCategory $model)
    {
        return $model->newQuery()->whereNull('deleted_at');
    }

    /**
     * Optional method if you want to use html builder.
     */
    // public function html()
    // {
    //     return $this->builder()
    //         ->setTableId('tax-categories-table')
    //         ->columns($this->getColumns())
    //         // send filters along with each ajax request
    //         ->minifiedAjax('', null, [
    //             'status' => 'function() { return $("#statusFilter").val(); }',
    //             'type'   => 'function() { return $("#typeFilter").val(); }',
    //         ])
    //         ->dom(
    //             '<"datatable-header d-flex justify-content-between align-items-center mb-3"lf>' .
    //             'rt' .
    //             '<"datatable-footer d-flex justify-content-between align-items-center mt-3"ipB>'
    //         )
    //         ->parameters([
    //             'responsive' => true,
    //             'autoWidth'  => false,
    //             'deferRender' => true,

    //             // enable state save and provide callbacks (JS functions as strings)
    //             'stateSave' => true,
    //             'stateSaveCallback' => 'function(settings, data) {
    //                 // attach current filters to state data, then persist
    //                 data.filter = {
    //                     status_filter: document.getElementById("statusFilter") ? document.getElementById("statusFilter").value : "",
    //                     type_filter: document.getElementById("typeFilter") ? document.getElementById("typeFilter").value : ""
    //                 };
    //                 localStorage.setItem("Tax_Categories", JSON.stringify(data));
    //             }',
    //             'stateLoadCallback' => 'function(settings) {
    //                 // read saved state (if any) and populate filter inputs BEFORE initial draw
    //                 var data = JSON.parse(localStorage.getItem("Tax_Categories"));
    //                 if (data && data.filter) {
    //                     if (document.getElementById("statusFilter")) {
    //                         document.getElementById("statusFilter").value = data.filter.status_filter || "";
    //                     }
    //                     if (document.getElementById("typeFilter")) {
    //                         document.getElementById("typeFilter").value = data.filter.type_filter || "";
    //                     }
    //                 }
    //                 return data;
    //             }',

    //             // initComplete runs after table init — bind change handlers and reset
    //             'initComplete' => 'function(settings, json) {
    //                 var api = this.api();

    //                 // When filters change, reload server-side data (these filters are sent via minifiedAjax data above)
    //                 var statusEl = document.getElementById("statusFilter");
    //                 var typeEl = document.getElementById("typeFilter");
    //                 var resetEl = document.getElementById("resetFilters");

    //                 if (statusEl) {
    //                     statusEl.addEventListener("change", function() {
    //                         api.ajax.reload();
    //                     });
    //                 }

    //                 if (typeEl) {
    //                     typeEl.addEventListener("change", function() {
    //                         api.ajax.reload();
    //                     });
    //                 }

    //                 if (resetEl) {
    //                     resetEl.addEventListener("click", function(e) {
    //                         e.preventDefault();
    //                         if (statusEl) statusEl.value = "";
    //                         if (typeEl) typeEl.value = "";
    //                         localStorage.removeItem("Tax_Categories"); // clear saved state
    //                         api.search("").columns().search("").draw();
    //                     });
    //                 }
    //             }',
    //         ])
    //         ->orderBy(1);
    // }

    public function html()
    {
        return $this->builder()
            ->setTableId('tax-categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'status' => 'function() { return $("#statusFilter").val(); }',
                'type' => 'function() { return $("#typeFilter").val(); }',
            ])
            ->dom('<"datatable-header d-flex justify-content-between align-items-center mb-3"lf>rt<"datatable-footer d-flex justify-content-between align-items-center mt-3"ipB>')
            ->parameters([
                'responsive' => true,
                'autoWidth' => false,
                'deferRender' => true,

                'stateSave' => true,

                'stateSaveCallback' => 'function(settings, data) {
                    data.filter = {
                        status: document.getElementById("statusFilter") ? document.getElementById("statusFilter").value : "",
                        type: document.getElementById("typeFilter") ? document.getElementById("typeFilter").value : ""
                    };
                    localStorage.setItem("Tax_Categories", JSON.stringify(data));
                }',

                'stateLoadCallback' => 'function(settings) {
                    return JSON.parse(localStorage.getItem("Tax_Categories")) || null;
                }',

                'initComplete' => 'function(settings, json) {
                    var api = this.api();
                    var state = api.state.loaded();
                    var statusEl = document.getElementById("statusFilter");
                    var typeEl = document.getElementById("typeFilter");
                    var resetEl = document.getElementById("resetFilters");

                    // Apply saved filters
                    if (state && state.filter) {
                        if (statusEl) {
                            statusEl.value = state.filter.status;
                            api.column(7).search(state.filter.status);
                        }
                        if (typeEl) {
                            typeEl.value = state.filter.type;
                            api.column(2).search(state.filter.type);
                        }
                        api.draw(); // apply searches
                    }

                    // Bind change events
                    if (statusEl) {
                        statusEl.addEventListener("change", function() {
                            api.column(7).search(this.value).draw();
                        });
                    }
                    if (typeEl) {
                        typeEl.addEventListener("change", function() {
                            api.column(2).search(this.value).draw();
                        });
                    }

                    // Reset
                    if (resetEl) {
                        resetEl.addEventListener("click", function(e) {
                            e.preventDefault();
                            if (statusEl) statusEl.value = "";
                            if (typeEl) typeEl.value = "";
                            localStorage.removeItem("Tax_Categories");
                            api.search("").columns().search("").draw();
                        });
                    }
                }',
            ])
            ->orderBy(1);
    }

    

    /**
     * Define table columns.
     */
    protected function getColumns()
    {
        return [
            'id',
            // 'uuid',
            // 'company_id',
            'name',
            'type',
            'cgst',
            'sgst',
            'igst',
            'is_system' => ['title' => 'System'],
            'status',
            // 'created_at',
            // 'updated_at',
            'action' => ['exportable' => true, 'printable' => false, 'width' => 120],
        ];
    }

    protected function filename(): string
    {
        return 'TaxCategories_' . date('YmdHis');
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\ItemExport;
use App\Helpers\AjaxResponse;
use App\Repositories\ItemRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class ItemExportController extends Controller
{
    protected ItemRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(ItemRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:item.print')->only('print');
        $this->middleware('permission:item.export')->only(['export']);

        $this->repository = $repository;
        $this->companyService = $companyService;


        $this->middleware(function ($request, $next) {
            $this->companyId = session('company_id');
            return $next($request);
        });
    }

    public function print(Request $request): JsonResponse
    {

        $request->validate([
            'format' => 'required|in:print,pdf',
        ]);

        $company = $this->companyService->current($this->companyId);
        $items = $this->repository->all(
            columns: ['*'],
            with: ['itemGroup','taxCategory','currentYearBalance','unit'],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Print Name", "class" => "text-start ps-2"],
                ["label" => "Group", "class" => "text-start ps-2"],
                ["label" => "Unit", "class" => "text-start ps-2"],
                // ["label" => "Tax Cate.", "class" => "text-start ps-2"],
                ["label" => "HSN/SAC", "class" => "text-start ps-2"],
                // ["label" => "Ope. Stock", "class" => "text-end ps-2"],
                // ["label" => "Ope. Value", "class" => "text-end ps-2"],
            ],
            "body" => []
        ];

        foreach ($items as $key => $item) {
            $table["body"][] = [
                [
                    "value" => ($key + 1) . '.',
                    "class" => "text-start",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($item?->print_name)->limit(30) ?? '',
                    "class" => "text-start ps-2",
                    "style" => "width: 20%;",
                ],
                [
                    "value" => $item?->itemGroup?->name ?? '',
                    "class" => "text-start ps-2",
                    "style" => "width: 20%;",
                ],
                [
                    "value" => $item?->unit?->name ?? '',
                    "class" => "text-start ps-2",
                    "style" => "width: 10%;",
                ],
                // [
                //     "value" => str($item?->taxCategory?->name)->limit(30) ?? '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 20%;",
                // ],
                [
                    "value" => $item?->hsn_sac_code ?? '',
                    "class" => "text-start ps-2",
                    "style" => "width: 10%;",
                ],
                // [
                //     "value" => $item?->currentYearBalance?->opening_qty ?? '',
                //     "class" => "text-end ps-2",
                //     "style" => "width: 10%;",
                // ],
                // [
                //     "value" => $item?->currentYearBalance?->opening_value ?? '',
                //     "class" => "text-end ps-2",
                //     "style" => "width: 10%;",
                // ],
            ];
        }


        $data = [
            'company' => $company,
            'units' => $items,
            'table' => $table,
        ];


        $html = view('pages.masters.unit.print', $data)->render();

        return AjaxResponse::success(
            message: 'Unit fetched successfully',
            data: [
                'html' => $html,
            ]
        );
    }

    public function exportExcel(): JsonResponse
    {
        return $this->exportByFormat('xlsx');
    }

    public function exportCsv(): JsonResponse
    {
        return $this->exportByFormat('csv');
    }

    private function exportByFormat(string $format): JsonResponse
    {
        $company = $this->companyService->current($this->companyId);

        $items = $this->repository->all(
            columns: ['*'],
            with: ['itemGroup','taxCategory','currentYearBalance','unit'],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'name'
        );

        $headings = ['Name', 'Print Name', 'Group','Unit','Tax Category','HSN/SAC','Opening Stock','Opening Value'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_items_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new ItemExport($company, $items, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'Items Exported successfully ({$format})',
                data: [
                    'file_url' => asset("storage/{$directory}/{$fileName}"),
                    'file_name' => $fileName,
                ]
            );
        } catch (Throwable $e) {
            return AjaxResponse::error(
                message: 'Export failed',
                errors: [$e->getMessage()],
            );
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\TaxCategoryExport;
use App\Helpers\AjaxResponse;
use App\Repositories\TaxCategoryRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class TaxCategoryExportController extends Controller
{
    protected TaxCategoryRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(TaxCategoryRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:tax_category.print')->only('print');
        $this->middleware('permission:tax_category.export')->only(['export']);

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

        $taxCategories = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Name", "class" => "text-start ps-2"],
                ["label" => "Type", "class" => "text-start"],
                ["label" => "CGST", "class" => "text-end pe-2"],
                ["label" => "SGST", "class" => "text-end pe-2"],
                ["label" => "IGST", "class" => "text-end pe-2"],
            ],
            "body" => []
        ];

        foreach ($taxCategories as $key => $category) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($category->name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => $category->type ? ucfirst($category->type) : '-',
                    "class" => "text-start",
                    "style" => "width: 15%;",
                ],
                [
                    "value" => $category->cgst ?: '',
                    "class" => "text-end pe-2",
                    "style" => "width: 15%;",
                ],
                [
                    "value" => $category->sgst ?: '',
                    "class" => "text-end pe-2",
                    "style" => "width: 15%;",
                ],
                [
                    "value" => $category->igst ?: '',
                    "class" => "text-end pe-2",
                    "style" => "width: 15%;",
                ],
            ];
        }



        $data = [
            'company' => $company,
            'taxCategories' => $taxCategories,
            'table' => $table,
        ];


        $html = view('pages.masters.tax-category.print', $data)->render();

        return AjaxResponse::success(
            message: 'Tax Categories fetched successfully',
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
        
        $taxCategories = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );

        $headings = ['Name', 'Type', 'CGST', 'SGST', 'IGST'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_tax_categories_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new TaxCategoryExport($company, $taxCategories, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'Tax Categories Exported successfully ({$format})',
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

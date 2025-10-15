<?php

namespace App\Http\Controllers;

use App\Exports\TdsCategoryExport;
use App\Helpers\AjaxResponse;
use App\Repositories\TdsCategoryRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class TdsCategoryExportController extends Controller
{
    protected TdsCategoryRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(TdsCategoryRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:tds_category.print')->only('print');
        $this->middleware('permission:tds_category.export')->only(['export']);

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

        $tdsCategory = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'category_name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Category Name", "class" => "text-start ps-2"],
                ["label" => "Section", "class" => "text-start ps-2"],
                ["label" => "Rate", "class" => "text-start ps-2"],
                ["label" => "Applicable To Company / Individual", "class" => "text-start ps-2"],                
            ],
            "body" => []
        ];

        foreach ($tdsCategory as $key => $tdsCate) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($tdsCate->category_name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => str($tdsCate->section)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 25%;",
                ],
                [
                    "value" => str($tdsCate->rate)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 10%;",
                ],
                [
                    "value" => str($tdsCate->applicable_to)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 25%;",
                ],
            ];
        }



        $data = [
            'company' => $company,
            'tdsCategory' => $tdsCategory,
            'table' => $table,
        ];


        $html = view('pages.masters.tds-category.print', $data)->render();

        return AjaxResponse::success(
            message: 'TDS Category fetched successfully',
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

        $tdsCategory = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'category_name'
        );

        $headings = ['Category Name', ' Section', 'Rate', 'Applicable To Company / Individual' , 'Type', 'Description'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_TDS_category_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new TdsCategoryExport($company, $tdsCategory, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'TDS Category Exported successfully ({$format})',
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

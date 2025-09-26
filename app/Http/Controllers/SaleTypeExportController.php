<?php

namespace App\Http\Controllers;

use App\Exports\SaleTypeExport;
use App\Repositories\SaleTypeRepository;
use App\Helpers\AjaxResponse;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class SaleTypeExportController extends Controller
{
    protected SaleTypeRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(SaleTypeRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:sale_type.print')->only('print');
        $this->middleware('permission:sale_type.export')->only(['export']);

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

        $saleTypes = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Name", "class" => "text-start ps-2"],
            ],
            "body" => []
        ];

        foreach ($saleTypes as $key => $category) {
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
            ];
        }



        $data = [
            'company' => $company,
            'saleTypes' => $saleTypes,
            'table' => $table,
        ];


        $html = view('pages.masters.sale-type.print', $data)->render();

        return AjaxResponse::success(
            message: 'Sale Type fetched successfully',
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
        
        $saleTypes = $this->repository->all(
            columns: ['*'],
            with: ['account:id,name'],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );

        $headings = ['Name','Specify Account','Taxation Type','Transaction Type','Region','CGST %','SGST %','IGST %'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_sale_types_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new SaleTypeExport($company, $saleTypes, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'Sale Types Exported successfully ({$format})',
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

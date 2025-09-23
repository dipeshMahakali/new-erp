<?php

namespace App\Http\Controllers;

use App\Exports\UnitExport;
use App\Helpers\AjaxResponse;
use App\Repositories\UnitRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class UnitExportController extends Controller
{
    protected UnitRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(UnitRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:unit.print')->only('print');
        $this->middleware('permission:unit.export')->only(['export']);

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

        $units = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Name", "class" => "text-start ps-2"],
                ["label" => "Print Name", "class" => "text-start ps-2"],
                ["label" => "UQC", "class" => "text-start ps-2"],
            ],
            "body" => []
        ];

        foreach ($units as $key => $unit) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($unit->name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => str($unit->print_name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => $unit->uqc ?: '',
                    "class" => "text-start ps-2",
                    "style" => "width: 25%;",
                ],
            ];
        }



        $data = [
            'company' => $company,
            'units' => $units,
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

        $units = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'name'
        );

        $headings = ['Name', 'Print Name', 'UQC'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_units_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new UnitExport($company, $units, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'Units Exported successfully ({$format})',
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

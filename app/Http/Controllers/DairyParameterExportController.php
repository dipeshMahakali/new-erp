<?php

namespace App\Http\Controllers;

use App\Exports\DairyParameterExport;
use App\Helpers\AjaxResponse;
use App\Repositories\DairyParameterRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class DairyParameterExportController extends Controller
{
    protected DairyParameterRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(DairyParameterRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:dairy_parameter.print')->only('print');
        $this->middleware('permission:dairy_parameter.export')->only(['export']);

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

        $dairyParameters = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'id'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Condition", "class" => "text-start ps-2"],
                ["label" => "Element", "class" => "text-start ps-2"],
                ["label" => "Guarantee", "class" => "text-end ps-2"],
            ],
            "body" => []
        ];

        foreach ($dairyParameters as $key => $dairyParameter) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($dairyParameter->condition_id),
                    "class" => "text-end ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => str($dairyParameter->element_id),
                    "class" => "text-end ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => str($dairyParameter->guarantee),
                    "class" => "text-end ps-2",
                    "style" => "width: 35%;",
                ],
            ];
        }

        $data = [
            'company' => $company,
            'dairyParamters' => $dairyParameters,
            'table' => $table,
        ];

        $html = view('pages.masters.dairy-parameter.print', $data)->render();

        return AjaxResponse::success(
            message: 'Dairy Parameters fetched successfully',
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

        $dairyParameters = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'id'
        );

        $headings = ['Condition_id', 'Element_id','Guarantee'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_dairy_parameters_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new DairyParameterExport($company, $dairyParameters, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'dairy Parameters Exported successfully ({$format})',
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

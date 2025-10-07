<?php

namespace App\Http\Controllers;

use App\Exports\DestinationExport;
use App\Exports\GodownExport;
use App\Helpers\AjaxResponse;
use App\Models\Destination;
use App\Repositories\GodownRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class GodownExportController extends Controller
{
    protected GodownRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(GodownRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:godown.print')->only('print');
        $this->middleware('permission:godown.export')->only(['export']);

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

        $godowns = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'),
            ],
            orderBy: 'godown_name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Destination Name", "class" => "text-start ps-2"],
                ["label" => "Godown Name", "class" => "text-start ps-2"],                
                ["label" => "Remark", "class" => "text-start ps-2"],                                           
            ],
            "body" => []
        ];

        foreach ($godowns as $key => $godown) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($godown->destinationName->name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => str($godown->godown_name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],               
                [
                    "value" => $godown->remark ?: '',
                    "class" => "text-center ps-2",
                    "style" => "width: 25%;",
                ],                              
            ];
        }



        $data = [
            'company' => $company,
            'godowns' => $godowns,
            'table' => $table,
        ];


        $html = view('pages.masters.godown.print', $data)->render();

        return AjaxResponse::success(
            message: 'Destination fetched successfully',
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

        $godowns = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'),
            ],
            orderBy: 'godown_name'
        );

        $headings = ['Destination Name', 'Godown Name', 'Remark'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_godowns_" . now()->format('d_m_Y_His') . ".{$format}";

        try {
            Excel::store(
                new GodownExport($company, $godowns, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );


            return AjaxResponse::success(
                message: 'Godowns Exported successfully ({$format})',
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

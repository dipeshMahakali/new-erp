<?php

namespace App\Http\Controllers;

use App\Exports\AccountGroupExport;
use App\Exports\BillSundryExport;
use App\Services\CompanyService;
use App\Helpers\AjaxResponse;
use App\Models\BillSundry;
use App\Repositories\BillSundryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class BillSundryExportController extends Controller
{
    protected BillSundryRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(BillSundryRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:bill_sundry.print')->only('print');
        $this->middleware('permission:bill_sundry.export')->only(['export']);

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

        $billSundries = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-center"],
                ["label" => "Name", "class" => "text-start ps-2"],
                ["label" => "Type", "class" => "text-start ps-2"],
            ],
            "body" => []
        ];

        foreach ($billSundries as $key => $billSundry) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($billSundry->name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 40%;",
                ],
                [
                    "value" => Str::title($billSundry->bill_sundry_type),
                    "class" => "text-start ps-2",
                    "style" => "width: 40%;",
                ],
            ];
        }



        $data = [
            'company' => $company,
            'billSundries' => $billSundries,
            'table' => $table,
        ];


        $html = view('pages.masters.bill-sundry.print', $data)->render();

        return AjaxResponse::success(
            message: 'Bill Sundry fetched successfully',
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

        $billSundries = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );


        $headings = ['Name','Type'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_bill_sundries_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new BillSundryExport($company, $billSundries, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'Bill Sundry Exported successfully ({$format})',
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

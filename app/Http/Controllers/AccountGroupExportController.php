<?php

namespace App\Http\Controllers;

use App\Exports\AccountGroupExport;
use App\Repositories\AccountGroupRepository;
use App\Services\CompanyService;
use App\Helpers\AjaxResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class AccountGroupExportController extends Controller
{
    protected AccountGroupRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(AccountGroupRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:account_group.print')->only('print');
        $this->middleware('permission:account_group.export')->only(['export']);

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

        $accountGroups = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );

        $table = [
            "head" => [
                ["label" => "No.", "class" => "text-start"],
                ["label" => "Name", "class" => "text-start ps-2"],
                ["label" => "Parent Group", "class" => "text-start"],
                ["label" => "Group Type", "class" => "text-start"],
            ],
            "body" => []
        ];

        foreach ($accountGroups as $key => $group) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($group->name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 40%;",
                ],
                [
                    "value" => $group->parent_id ? ($group->parent->name ?? 'Unknown') : 'Primary Group',
                    "class" => "text-start ps-2",
                    "style" => "width: 40%;",
                ],
                [
                    "value" => $group->type ? ucfirst($group->type) : '-',
                    "class" => "text-start ps-2",
                    "style" => "width: 15%;",
                ],
            ];
        }



        $data = [
            'company' => $company,
            'accountGroups' => $accountGroups,
            'table' => $table,
        ];


        $html = view('pages.masters.account-group.print', $data)->render();

        return AjaxResponse::success(
            message: 'Account Group fetched successfully',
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
        $accountGroups = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            orderBy: 'name'
        );



        $headings = ['Name', 'Parent Group', 'Group Type'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_account_groups_" . now()->format('d_m_Y_His') . ".{$format}";
        
        try {
            Excel::store(
                new AccountGroupExport($company, $accountGroups, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            
            return AjaxResponse::success(
                message: 'Account Group Exported successfully ({$format})',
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

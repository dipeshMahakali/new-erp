<?php

namespace App\Http\Controllers;

use App\Exports\AccountExport;
use App\Repositories\AccountRepository;
use App\Services\CompanyService;
use App\Helpers\AjaxResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class AccountExportController extends Controller
{
    protected AccountRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(AccountRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:account.print')->only('print');
        $this->middleware('permission:account.export')->only(['export']);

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

        $accounts = $this->repository->all(
            columns: ['*'],
            with: ['currentYearBalance', 'accountGroup'],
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
                ["label" => "Parent Group", "class" => "text-start"],
                ["label" => "Ope. Bal.(Dr)", "class" => "text-end"],
                ["label" => "Ope. Bal.(Cr)", "class" => "text-end"],

            ],
            "body" => []
        ];

        $columnWidths = [
            'sr' => '5%',
            'name' => '30%',
            'group' => '30%',
            'dr' => '15%',
            'cr' => '15%',
        ];

        foreach ($accounts as $key => $account) {
            $cyb = $account->currentYearBalance;
            $openingDrBalance = $cyb && $cyb->opening_type === 'D' ? $cyb->opening_balance : '0.00';
            $openingCrBalance = $cyb && $cyb->opening_type === 'C' ? $cyb->opening_balance : '0.00';

            $accountGroupName = $account?->accountGroup?->name;

            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: {$columnWidths['sr']};",
                ],
                [
                    "value" => str($account->name)->limit(25),
                    "class" => "text-start ps-2",
                    "style" => "width: {$columnWidths['name']};",
                ],
                [
                    "value" => $accountGroupName ? str($accountGroupName)->limit(25) : 'N/A',
                    "class" => "text-start ps-2",
                    "style" => "width: {$columnWidths['group']};",
                ],
                [
                    "value" => $openingDrBalance,
                    "class" => "text-end pe-2", // Right-align for numbers
                    "style" => "width: {$columnWidths['dr']};",
                ],
                [
                    "value" => $openingCrBalance,
                    "class" => "text-end pe-2", // Right-align for numbers
                    "style" => "width: {$columnWidths['cr']};",
                ],
            ];
        }


        $data = [
            'company' => $company,
            'accountGroups' => $accounts,
            'table' => $table,
        ];


        $html = view('pages.masters.account.print', $data)->render();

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
        $accounts = $this->repository->all(
            columns: ['*'],
            with: ['currentYearBalance', 'accountGroup','bankDetail','taxDetail','preference','state','country'],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'), 
            ],
            orderBy: 'name'
        );
        // dd($accounts);

        $headings = ['Name',
                    'Group Name',
                    'Opening Balance(Dr)',
                    'Opening Balance(Cr)',
                    'Address Line 1',
                    'Address Line 2',
                    'Country',
                    'State',
                    'City',
                    'Dealer Type',
                    'Fill.Freq.',
                    'GSTIN',
                    'Tax Type',
                    'GST Type',
                    'GST No.',
                    'Mobile No.',
                    'WhatsApp No.',
                    'IT PAN',
                    'TIN',
                    'Email',
                    'Station',
                    'PIN',
                    'Distance',
                    'Contact Person',
                    'Transport',
                    'Transport Mode',
                    'Bank Name',
                    'Branch Name',
                    'Account Number',
                    'IFSC Code',
                    'Bill By Bill',
                    'HSN/SAC Code',
                    'ITC Eligibility',
                    'RCM Nature'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_accounts_" . now()->format('d_m_Y_His') . ".{$format}";

        try {
            Excel::store(
                new AccountExport($company, $accounts, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );


            return AjaxResponse::success(
                message: 'Accounts  Exported successfully ({$format})',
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

<?php

namespace App\Http\Controllers;

use App\Exports\DestinationExport;
use App\Helpers\AjaxResponse;
use App\Models\Destination;
use App\Repositories\DestinationRepository;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class DestinationExportController extends Controller
{
    protected DestinationRepository $repository;
    protected int $companyId;
    protected  $companyService;

    public function __construct(DestinationRepository $repository, CompanyService $companyService)
    {

        $this->middleware('permission:destination.print')->only('print');
        $this->middleware('permission:destination.export')->only(['export']);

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

        $destinations = $this->repository->all(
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
                ["label" => "Contact Person Name", "class" => "text-start ps-2"],
                // ["label" => "Email", "class" => "text-start ps-2"],
                ["label" => "Mobile Number", "class" => "text-start ps-2"],
                // ["label" => "Phone Number", "class" => "text-start ps-2"],
                ["label" => "Kms.", "class" => "text-start ps-2"],
                // ["label" => "Address One", "class" => "text-start ps-2"],
                // ["label" => "Address Two", "class" => "text-start ps-2"],
                // ["label" => "Country", "class" => "text-start ps-2"],
                // ["label" => "State", "class" => "text-start ps-2"],
                // ["label" => "City", "class" => "text-start ps-2"],
                // ["label" => "District", "class" => "text-start ps-2"],
                // ["label" => "Taluka", "class" => "text-start ps-2"],
                // ["label" => "Postal Code", "class" => "text-start ps-2"],
            ],
            "body" => []
        ];

        foreach ($destinations as $key => $destination) {
            $table["body"][] = [
                [
                    "value" => $key + 1 . '.',
                    "class" => "text-center",
                    "style" => "width: 5%;",
                ],
                [
                    "value" => str($destination->name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                [
                    "value" => str($destination->contact_person_name)->limit(40),
                    "class" => "text-start ps-2",
                    "style" => "width: 35%;",
                ],
                // [
                //     "value" => str($destination->email)->limit(40),
                //     "class" => "text-start ps-2",
                //     "style" => "width: 35%;",
                // ],
                [
                    "value" => $destination->mobile_number ?: 'N/A',
                    "class" => "text-center ps-2",
                    "style" => "width: 25%;",
                ],
                // [
                //     "value" => $destination->phone_number ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->kms ?: '0',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->address_one ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->address_two ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],

                // [
                //     "value" => $destination->country->name ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->state->name ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->city ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->district ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->taluka ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
                // [
                //     "value" => $destination->postal_code ?: '',
                //     "class" => "text-start ps-2",
                //     "style" => "width: 25%;",
                // ],
            ];
        }



        $data = [
            'company' => $company,
            'destinations' => $destinations,
            'table' => $table,
        ];


        $html = view('pages.masters.destination.print', $data)->render();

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

        $destinations = $this->repository->all(
            columns: ['*'],
            with: [],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status('active'),
            ],
            orderBy: 'name'
        );

        $headings = ['Name', 'Contact Person Name', 'Email', 'Mobile', 'Phone', 'Kms.', 'Adreess One', 'Adress Two', 'Country', 'State', 'City', 'District', 'Taluka', 'Postal Code'];


        $directory = 'master_reports';
        $directoryPath = storage_path("app/public/{$directory}");

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0777, true, true);
        }


        $companyNameSlug = Str::slug($company->print_name, '_');
        $fileName = "{$companyNameSlug}_destinations_" . now()->format('d_m_Y_His') . ".{$format}";

        try {
            Excel::store(
                new DestinationExport($company, $destinations, $headings),
                "{$directory}/{$fileName}",
                'public',
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );


            return AjaxResponse::success(
                message: 'Destinations Exported successfully ({$format})',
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

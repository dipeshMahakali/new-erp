<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CommonRepository;

use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    // protected CommonRepository $commonRepo;
    // protected int $companyId;

    // public function __construct() {
    //     $this->companyId = (int) session('company_id');
    // }

    // public function createCompany(array $data): Company
    // {
    //     return DB::transaction(function () use ($data) {

    //         $data['code'] = $this->repository->nextCode();

    //         $company = $this->repository->create($data);

    //         app(CompanySetupService::class)->setupFor($company, $data);
            
    //         return $company;
    //     });
    // }
    

   
}

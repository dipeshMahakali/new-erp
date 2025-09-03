<?php
namespace App\Services;

use App\Models\Company;

class CompanyService
{
    public function current(?int $companyId = null) : ?Company
    {
        if (!$companyId) {
            $companyId = session('company_id');
        }

        return Company::find($companyId);
    }
}

<?php

namespace App\Repositories;

use App\Models\Account;

class CommonRepository
{
    protected $accountGroupRepo;
    protected $countryRepo;
    protected $stateRepo;
    protected $taxCategoryRepo;
    protected $unitRepo;
    protected $accountRepo;
    protected $companyRepo;
    protected $financialYearRepo;

    public function __construct(
        AccountGroupRepository $accountGroupRepo,
        CountryRepository $countryRepo,
        StateRepository $stateRepo,
        TaxCategoryRepository $taxCategoryRepo,
        UnitRepository $unitRepo,
        AccountRepository $accountRepo,
        CompanyRepository $companyRepo,
        FinancialYearRepository $financialYearRepo
        
    ) {
        $this->accountGroupRepo  = $accountGroupRepo;
        $this->countryRepo       = $countryRepo;
        $this->stateRepo         = $stateRepo;
        $this->taxCategoryRepo   = $taxCategoryRepo;
        $this->unitRepo   = $unitRepo;
        $this->accountRepo   = $accountRepo;
        $this->companyRepo   = $companyRepo;
        $this->financialYearRepo   = $financialYearRepo;

    }

    public function getAccountGroups(int $companyId, $columns = ['*'])
    {
        return $this->accountGroupRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getCountries($columns = ['*'])
    {
        return $this->countryRepo->all($columns);
    }

    public function getStates($columns = ['*'])
    {
        return $this->stateRepo->all($columns);
    }

    public function getTaxCategories(int $companyId, $columns = ['*'])
    {
        return $this->taxCategoryRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function accountGroupsForFieldValidation(int $companyId)
    {
        return $this->accountGroupRepo->accountGroupsForFieldValidation($companyId);
    }

    public function getUnits(int $companyId, $columns = ['*'])
    {
        return $this->unitRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getAccounts(int $companyId, $columns = ['*'])
    {
        return $this->accountRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getBankDetails()
    {
        return Account::with('bankDetail:id,bank_name,account_id')
        ->get()
        ->pluck('bankDetail')
        ->filter()
        ->mapWithKeys(fn($detail) => [$detail->id => $detail->bank_name])
        ->toArray();
    }

    public function getCompanies($columns = ['*'],)
    {
        return $this->companyRepo->all(
            columns: $columns,
            with: [],
            filters: ['status' => true],
            scopes: [],
            orderBy: 'name'
        );

    }

    public function getUserCompanies($columns = ['*'])
    {
        return $this->companyRepo->all(
            columns: $columns,
            with: [],
            filters: ['status' => true],
            scopes: [],
            orderBy: 'name'
        );

    }

    public function getFinancialYears($columns = ['*'])
    {
        return $this->financialYearRepo->all(
            columns: $columns,
            with: [],
            filters: ['status' => true],
            scopes: [],
            orderBy: 'id'
        );
    }

    public function getCompany(int $companyId, array $columns = ['*'])
    {
        return $this->companyRepo->find(
            id: $companyId,
            with: [],
            filter: ['status' => true],
            columns: ['*'],
        );
    }

    public function getFinancialYear(int $financialYearId,array $columns = ['*'])
    {
        return $this->financialYearRepo->find(
            id: $financialYearId,
            with: [],
            filter: ['status' => true],
            columns: ['*'],
        );
    }

    public function getCompanyByUUID(string $uuid, array $columns = ['*'], array $with = [])
    {
        return $this->companyRepo->findByUuid(
            uuid: $uuid,
            with: $with,
            filter: ['status' => true],
            columns: ['*'],
        );
    }
}

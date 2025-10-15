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
    protected $conditionRepo;
    protected $voucherRepo;
    protected $itemRepo;
    protected $elementRepo;
    protected $destinationRepo;

    public function __construct(
        AccountGroupRepository $accountGroupRepo,
        CountryRepository $countryRepo,
        StateRepository $stateRepo,
        TaxCategoryRepository $taxCategoryRepo,
        UnitRepository $unitRepo,
        AccountRepository $accountRepo,
        CompanyRepository $companyRepo,
        FinancialYearRepository $financialYearRepo,
        ConditionRepository $conditionRepo,
        VoucherRepository    $voucherRepo,
        ItemRepository    $itemRepo,
        ElementRepository $elementRepo,
        DestinationRepository $destinationRepo,

        
    ) {
        $this->accountGroupRepo  = $accountGroupRepo;
        $this->countryRepo       = $countryRepo;
        $this->stateRepo         = $stateRepo;
        $this->taxCategoryRepo   = $taxCategoryRepo;
        $this->unitRepo          = $unitRepo;
        $this->accountRepo       = $accountRepo;
        $this->companyRepo       = $companyRepo;
        $this->financialYearRepo = $financialYearRepo;
        $this->conditionRepo     = $conditionRepo;
        $this->voucherRepo       = $voucherRepo;
        $this->itemRepo          = $itemRepo;
        $this->elementRepo       = $elementRepo;
        $this->destinationRepo   = $destinationRepo;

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
        $group = $this->accountGroupRepo->all(
            with: ['accounts.bankDetails'],
            filters: ['code' => 130],
        )->first();

        $bankDetails = $group->accounts
            ->flatMap->bankDetails
            ->sortBy('id')
            ->map(fn($b) => ['id' => $b->id, 'bank_name' => $b->bank_name])
            ->values();

        return $bankDetails->pluck('bank_name','id');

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

    public function getBrokers(int $companyId, $columns = ['*'])
    {
        return $this->accountRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId, 'party_type' => ['broker']],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getSuppliers(int $companyId, $columns = ['*'])
    {
        return $this->accountRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId, 'party_type' => ['supplier']],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getConditions(int $companyId, $columns = ['*'])
    {
        return $this->conditionRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getItems(int $companyId, $columns = ['*'])
    {
        return $this->itemRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getElement(int $companyId, $columns = ['*'])
    {
        return $this->elementRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }

    public function getDestinations(int $companyId, $columns = ['*'])
    {
        return $this->destinationRepo->all(
            columns: $columns,
            with: [],
            filters: ['company_id' => $companyId],
            scopes: [],
            orderBy: 'name'
        );
    }
    
}

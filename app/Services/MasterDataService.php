<?php

namespace App\Services;

use App\Repositories\CommonRepository;
use Illuminate\Support\Collection;

class MasterDataService
{
    protected CommonRepository $commonRepo;

    public function __construct(CommonRepository $commonRepo)
    {
        $this->commonRepo = $commonRepo;
    }

    /**
     * Fetch master data dynamically
     * $type = 'accounts', 'brokers', 'units', etc.
     * $companyId required for company-specific data
     * $columns optional, defaults to ['id','name']
     */
    public function get(string $type, int $companyId = 0, array $columns = ['id','name']): Collection
    {
        return match($type) {
            'accounts'      => $this->commonRepo->getAccounts($companyId, $columns),
            'suppliers'     => $this->commonRepo->getSuppliers($companyId, $columns),
            'accountGroups' => $this->commonRepo->getAccountGroups($companyId, $columns),
            'brokers'       => $this->commonRepo->getBrokers($companyId, $columns),
            'units'         => $this->commonRepo->getUnits($companyId, $columns),
            'taxCategories' => $this->commonRepo->getTaxCategories($companyId, $columns),
            'conditions'    => $this->commonRepo->getConditions($companyId,$columns),
            'items'         => $this->commonRepo->getItems($companyId,$columns),
            'destinations'  => $this->commonRepo->getDestinations($companyId,$columns),
            'countries'     => $this->commonRepo->getCountries($columns),
            'states'        => $this->commonRepo->getStates($columns),
            'financialYears'=> $this->commonRepo->getFinancialYears($columns),
            default         => collect([]),
        };
    }

    public function purchaseOrderMasterData(int $companyId = 0): array
    {
        return [
            'suppliers'      => $this->get('suppliers', $companyId),
            'brokers'       => $this->get('brokers', $companyId),
            'conditions'   => $this->get('conditions', $companyId),
            'items'        => $this->get('items', $companyId),
            'destinations'        => $this->get('destinations', $companyId),
        ];
    }

    // /**
    //  * Fetch multiple master data at once
    //  */
    // public function all(int $companyId = 0): array
    // {
    //     return [
    //         'accounts'      => $this->get('accounts', $companyId),
    //         'suppliers'      => $this->get('suppliers', $companyId),
    //         'accountGroups' => $this->get('accountGroups', $companyId),
    //         'brokers'       => $this->get('brokers', $companyId),
    //         'units'         => $this->get('units', $companyId),
    //         'taxCategories' => $this->get('taxCategories', $companyId),
    //         'countries'     => $this->get('countries'),
    //         'states'        => $this->get('states'),
    //         'financialYears'=> $this->get('financialYears'),
    //     ];
    // }
}

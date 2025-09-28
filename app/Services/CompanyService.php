<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CommonRepository;
use App\Repositories\CompanyRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompanyService
{
    protected CompanyRepository $companyRepo;
    protected CommonRepository $commonRepo;
    protected UserRepository $userRepo;


    public function __construct(
        CompanyRepository $companyRepo,
        CommonRepository $commonRepo,
        UserRepository $userRepo,
    ) {
        $this->companyRepo = $companyRepo;
        $this->commonRepo = $commonRepo;
        $this->userRepo = $userRepo;
    }

    public function current(?int $companyId = null): ?Company
    {
        if (!$companyId) {
            $companyId = session('company_id');
        }
        return Company::find($companyId);
    }

    public function createCompany(array $data): Company
    {
        return DB::transaction(function () use ($data) {

            $data['code'] = $this->companyRepo->nextCode();

            $company = $this->companyRepo->create($data);

            $this->createFinancialYear($company, $data);

            $this->assignDefaultUsers($company);

            $this->assignDefaultAccountGroup($company);

            return $company;
        });
    }

    protected function createFinancialYear(Company $company, array $data): void
    {
        $start = Carbon::createFromFormat('Y-m-d', $data['financial_year_start']);

        $end = $start->month < 4
            ? Carbon::create($start->year, 3, 31)
            : Carbon::create($start->year + 1, 3, 31);

        $financialYearName = 'FY ' . $start->year . '-' . substr($end->year, -2);

        $company->financialYears()->create([
            ...Arr::only($data, ['uuid']),
            'name' => $financialYearName,
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'is_current' => true,
        ]);
    }

    protected function assignDefaultUsers(Company $company): void
    {
        $users = $this->userRepo->query()->where('is_default', true)->pluck('id');

        $authId = Auth::id();
        $users = $users->push($authId)->unique();

        $company->users()->attach($users, [
            'status' => true,
            'assigned_by' => $authId,
            'assigned_at' => now(),
            'created_at' => now(),
        ]);
    }

    protected function assignDefaultAccountGroup(Company $company): void
    {

        $groups = DB::table('default_account_groups')
            ->where('status', true)
            ->whereNull('deleted_at')
            ->get();

        foreach ($groups as $group) {
            $parentId = null;

            if ($group->parent_code !== null) {
                $parentId = DB::table('account_groups')
                    ->where('code', $group->parent_code)
                    ->where('company_id', $company->id)
                    ->where('status', true)
                    ->whereNull('deleted_at')
                    ->value('id');
            }

            $data = [
                'uuid' => Str::uuid(),
                'company_id' => $company->id,
                'name' => $group->name,       // use -> instead of []
                'code' => $group->code,
                'type' => $group->type,
                'parent_id' => $parentId,
                'f_v' => $group->f_v,
                'is_system' => true,
                'status' => 1,
                'updated_at' => now(),
                'created_at' => now(),
            ];

            $id = DB::table('account_groups')->insertGetId($data);

            $seqCode = [
                'account_group_id' => $id,
                'last_code' => $group->code * 100,
                'company_id' => $company->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('account_code_sequences')->insert($seqCode);
        }
    }
}

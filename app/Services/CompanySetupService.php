<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AccountCodeSequence;
use App\Models\AccountGroup;
use App\Models\Company;
use App\Models\FinancialYear;
use App\Repositories\CommonRepository;
use App\Repositories\CompanyRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompanySetupService
{

    protected CommonRepository $commonRepo;
    protected UserRepository $userRepo;

    public function __construct(
        CommonRepository $commonRepo,
        UserRepository $userRepo,
    ) {
        $this->commonRepo = $commonRepo;
        $this->userRepo = $userRepo;
    }


    public function setupFor(Company $company, array $data): void
    {
        $financialYear = $this->createFinancialYear($company, $data);

        $this->assignDefaultUsers($company);

        $this->assignDefaultAccountGroup($company);
        $this->assignDefaultAccounts($company,  $financialYear->id);
    }

    protected function createFinancialYear(Company $company, array $data): FinancialYear
    {
        $start = Carbon::createFromFormat('Y-m-d', $data['financial_year_start']);

        $end = $start->month < 4
            ? Carbon::create($start->year, 3, 31)
            : Carbon::create($start->year + 1, 3, 31);

        $financialYearName = 'FY ' . $start->year . '-' . substr($end->year, -2);

        return $company->financialYears()->create([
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

            ->get();

        foreach ($groups as $group) {
            $parentId = null;

            if ($group->parent_code !== null) {
                $parentId = AccountGroup::where('code', $group->parent_code)
                    ->where('company_id', $company->id)
                    ->where('status', true)
                    ->value('id');
            }

            $data = [
                'uuid' => Str::uuid(),
                'company_id' => $company->id,
                'name' => $group->name,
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

    protected function assignDefaultAccounts(Company $company, int $financialYearId): void
    {
        $accounts = DB::table('default_accounts')
            ->where('status', true)
            ->get();

        foreach ($accounts as $account) {
            $groupId = AccountGroup::where('code', $account->group_code)->where('company_id', $company->id)
                ->where('status', true)->value('id');

            $sequenceCode = AccountCodeSequence::where('account_group_id', $groupId)->first();

            $account = Account::create([
                'uuid' => Str::uuid(),
                'account_group_id' => $groupId,
                'company_id' => $company->id,
                'name' => $account->name,
                'print_name' => $account->name,
                'code' => $sequenceCode->last_code,
                'group_id' => $groupId,
                'is_system' => true,
                'status' => true,
            ]);

            $account->preference()->create();
            $account->bankDetail()->create();
            $account->taxDetail()->create();
            $account->yearBalances()->create([
                'company_id' => $company->id,
                'financial_year_id' => $financialYearId,
            ]);

            $sequenceCode->increment('last_code');
        }
    }
}

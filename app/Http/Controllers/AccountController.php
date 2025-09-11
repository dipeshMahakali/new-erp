<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Account;
use App\Repositories\AccountRepository;
use App\Repositories\CommonRepository;
use App\Services\DataTables\AccountDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class AccountController extends Controller
{
    protected AccountRepository $repository;
    protected CommonRepository $commonRepository;
    protected AccountDataTable $dataTable;
    protected int $companyId;
    protected int $financialYearId;

    public function __construct(AccountRepository $repository, AccountDataTable $dataTable, CommonRepository $commonRepository)
    {
        // Permissions
        $this->middleware('permission:account.list')->only(['index', 'list']);
        $this->middleware('permission:account.create')->only(['create', 'store']);
        $this->middleware('permission:account.update')->only(['edit', 'update']);
        $this->middleware('permission:account.delete')->only(['destroy']);
        $this->middleware('permission:account.restore')->only(['restore']);

        $this->repository = $repository;
        $this->commonRepository = $commonRepository;
        $this->dataTable  = $dataTable;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = session('company_id');
            $this->financialYearId = session('financial_year_id');
            return $next($request);
        });
    }

    /** Show index page */
    public function index()
    {
        return view('pages.masters.account.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId,['name','id']);
        $countries = $this->commonRepository->getCountries(['name','id']);
        $states = $this->commonRepository->getStates(['name_with_gst_code as name','id']);
        $taxCategories = $this->commonRepository->getTaxCategories($this->companyId,['name','id']);

        $accountGroupsForFieldFV = $this->commonRepository->accountGroupsForFieldValidation($this->companyId,['name','id']);

        // dd($accountGroupsForFieldFV);

        $modalData = [
            'title'         => __('titles.account.add'),
            'uuid'          => Str::uuid(),
            'data'          => null,
            'form_mode'     => 'create',
            'accountGroups' => $accountGroups,
            'accountGroupsFV' => $accountGroupsForFieldFV,
            'countries' => $countries,
            'states' => $states,
            'taxCategories' => $taxCategories,
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
        ]);
    }

    /** Store new account */
    public function store(StoreAccountRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['uuid'] = $request->uuid;
            
            if ($this->repository->existsByUuid($validated['uuid'])) {
                return AjaxResponse::success(__('messages.common.uuid'));
            }

            $account = $this->repository->create($validated, $this->companyId,$this->financialYearId);

            return AjaxResponse::success(__('messages.account.created'), $account, 201);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Load View Modal */
    public function show(Request $request, Account $account): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $account->load(['bankDetail','taxDetail','preference']);

        $account->currentYearBalance = $account->yearBalance($this->financialYearId);
        
        $account->opening_balance = 0;
        $account->balance_type = 'D';
        
        // dd($account);
        if ($account->currentYearBalance) {
            $account->opening_balance = $account->currentYearBalance->opening_balance;
            $account->balance_type = $account->currentYearBalance->opening_type;
        }

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId,['name','id']);
        $countries = $this->commonRepository->getCountries(['name','id']);
        $states = $this->commonRepository->getStates(['name_with_gst_code as name','id']);
        $taxCategories = $this->commonRepository->getTaxCategories($this->companyId,['name','id']);
        $accountGroupsForFieldFV = $this->commonRepository->accountGroupsForFieldValidation($this->companyId,['name','id']);
    

        $modalData = [
            'title'         => __('titles.account.view'),
            'uuid'          => null,
            'data'          => $account,
            'form_mode'     => 'view',
            'accountGroups' => $accountGroups,
            'countries' => $countries,
            'states' => $states,
            'taxCategories' => $taxCategories,
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, Account $account): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $account->load(['bankDetail','taxDetail','preference']);

        $account->currentYearBalance = $account->yearBalance($this->financialYearId);
        
        $account->opening_balance = 0;
        $account->balance_type = 'D';
        
        // dd($account);
        if ($account->currentYearBalance) {
            $account->opening_balance = $account->currentYearBalance->opening_balance;
            $account->balance_type = $account->currentYearBalance->opening_type;
        }
       

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId,['name','id']);
        $accountGroupsForField = $this->commonRepository->accountGroupsForFieldValidation($this->companyId,['name','id']);
        
        $countries = $this->commonRepository->getCountries(['name','id']);
        $states = $this->commonRepository->getStates(['name_with_gst_code as name','id']);
        $taxCategories = $this->commonRepository->getTaxCategories($this->companyId,['name','id']);

        $modalData = [
            'title'         => __('titles.account.edit'),
            'uuid'          => null,
            'data'          => $account,
            'form_mode'     => 'edit',
            'accountGroups' => $accountGroups,
            'countries' => $countries,
            'states' => $states,
            'taxCategories' => $taxCategories,
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
        ]);
    }

    /** Update account */
    public function update(UpdateAccountRequest $request, Account $account): JsonResponse
    {
        try {
            $validated = $request->validated();

            $updated = $this->repository->updateAccount($account, $validated);

            return AjaxResponse::success(__('messages.account.updated'), $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Delete account */
    public function destroy(Request $request, Account $account): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            if ($this->repository->hasTransactions($account)) {
                return AjaxResponse::error(__('messages.account.has_transactions'));
            }

            $this->repository->deleteAccount($account);

            return AjaxResponse::success(__('messages.account.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Restore account */
    public function restore(Request $request, string $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid);

            return AjaxResponse::success(__('messages.account.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** List (DataTable) */
    public function list(): JsonResponse
    {
        $query = $this->repository->dataTableQuery($this->companyId);
        return $this->dataTable->getData($query);
    }
}
    
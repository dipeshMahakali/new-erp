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
use Illuminate\Contracts\View\View;

use function Laravel\Prompts\error;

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
    public function index(): View
    {
        return view('pages.masters.account.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId,['name','id']);
        $countries = $this->commonRepository->getCountries(['name','id']);
        $states = $this->commonRepository->getStates(['name_with_gst_code as name','id']);
        $taxCategories = $this->commonRepository->getTaxCategories($this->companyId,['name','id']);

        $accountGroupsForFieldFV = $this->commonRepository->accountGroupsForFieldValidation($this->companyId);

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

        return AjaxResponse::success(message: __('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
        ]);
    }

    /** Store new account */
    public function store(StoreAccountRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;
            $validated['financial_year_id'] = $this->companyId;
            $account = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.account.created'),data: $account,code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

    /** Load View Modal */
    public function show(Request $request, Account $account): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $account->load(['bankDetail','taxDetail','preference','currentYearBalance']);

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
            'accountGroupsFV' => $accountGroupsForFieldFV,
            'countries' => $countries,
            'states' => $states,
            'taxCategories' => $taxCategories,
        ];

        // dd($modalData);
        return AjaxResponse::success(message: __('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, Account $account): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }
        $account->load(['bankDetail','taxDetail','preference','currentYearBalance']);

        

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId,['name','id']);
        $countries = $this->commonRepository->getCountries(['name','id']);
        $states = $this->commonRepository->getStates(['name_with_gst_code as name','id']);
        $taxCategories = $this->commonRepository->getTaxCategories($this->companyId,['name','id']);
        $accountGroupsForFieldFV = $this->commonRepository->accountGroupsForFieldValidation($this->companyId,['name','id']);

        $modalData = [
            'title'         => __('titles.account.view'),
            'uuid'         => $account->uuid,
            'data'          => $account,
            'form_mode'     => 'edit',
            'accountGroups' => $accountGroups,
            'accountGroupsFV' => $accountGroupsForFieldFV,
            'countries' => $countries,
            'states' => $states,
            'taxCategories' => $taxCategories,
        ];


        return AjaxResponse::success(message: __('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
        ]);
    }

    /** Update account */
    public function update(UpdateAccountRequest $request, Account $account): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['financial_year_id'] = $this->financialYearId;

            $updated = $this->repository->update($account, $validated);

            return AjaxResponse::success(message : __('messages.account.updated'),data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

    /** Delete account */
    public function destroy(Request $request, Account $account): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {
            // if ($this->repository->hasTransactions($account)) {
            //     return AjaxResponse::error(__('messages.account.has_transactions'));
            // }

            $this->repository->delete($account);

            return AjaxResponse::success(message: __('messages.account.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(message : __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

    /** Restore account */
    public function restore(Request $request, string $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid, $this->financialYearId);

            return AjaxResponse::success(message: __('messages.account.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

     /** List (DataTable) */
     public function list(): JsonResponse
     {
         $data = $this->repository->all(
             columns: ['*'],
             with: ['creator:id,name', 'updater:id,name','accountGroup:id,name','currentYearBalance'],
             filters: ['company_id' => $this->companyId, 'party_type' => ['account', 'supplier', 'customer']],
             scopes: [
                fn($query) => $query->status() 
            ],
             orderBy: 'name'
         );
         
         return $this->dataTable->getData($data);
     }
}
    
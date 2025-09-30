<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreBrokerRequest;
use App\Http\Requests\UpdateBrokerRequest;
use App\Models\Account;
use App\Models\Broker;
use App\Repositories\AccountRepository;
use App\Repositories\CommonRepository;
use App\Services\DataTables\BrokerDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class BrokerController extends Controller
{
    protected AccountRepository $repository;
    protected CommonRepository $commonRepository;
    protected BrokerDataTable $dataTable;

    protected int $companyId;
    protected int $financialYearId;

    public function __construct(AccountRepository $repository, BrokerDataTable $dataTable, CommonRepository $commonRepository)
    {
        $this->middleware('permission:broker.list')->only(['index', 'list']);
        $this->middleware('permission:broker.create')->only(['create', 'store']);
        $this->middleware('permission:broker.update')->only(['edit', 'update']);
        $this->middleware('permission:broker.delete')->only('destroy');
        $this->middleware('permission:broker.restore')->only('restore');

        $this->repository = $repository;
        $this->commonRepository = $commonRepository;
        $this->dataTable = $dataTable;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = (int) session('company_id');
            $this->financialYearId = session('financial_year_id');
            return $next($request);
        });
    }

    /** Index Page */
    public function index(): View
    {
        return view('pages.masters.broker.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId, ['name', 'id', 'code']);
        $countries = $this->commonRepository->getCountries(['name', 'id']);
        $states = $this->commonRepository->getStates(['name', 'id']);
        $units = $this->commonRepository->getUnits($this->companyId, ['name', 'id']);

        // dd($accountGroups->toArray());

        $selectedBrokerGroupe = $accountGroups->firstWhere('code', '270'); 

        $selectedBrokerGroupeId = $selectedBrokerGroupe ? $selectedBrokerGroupe->id : null;


        $modalData = [
            'title'        => __('titles.broker.add'),
            'uuid'         => Str::uuid(),
            'data'         => null,
            'form_mode'    => 'create',
            'accountGroups' => $accountGroups,
            'units' => $units,
            'countries' => $countries,
            'states' => $states,
            'selected_broker_group_id' => $selectedBrokerGroupeId,
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-broker', compact('modalData'))->render(),
        ]);
    }

    /** Store */
    public function store(StoreBrokerRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;
            $validated['financial_year_id'] = $this->companyId;
            $account = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.broker.created'), data: $account, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'),
                errors: $e->getMessage()
            );
        }
    }

    /** Load View Modal */
    public function show(Request $request, Account $broker): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $broker->load(['bankDetail','taxDetail','preference','currentYearBalance']);

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId, ['name', 'id', 'code']);
        $countries = $this->commonRepository->getCountries(['name', 'id']);
        $states = $this->commonRepository->getStates(['name', 'id']);
        $units = $this->commonRepository->getUnits($this->companyId, ['name', 'id']);

        // dd($accountGroups->toArray());

        $selectedBrokerGroupe = $accountGroups->firstWhere('code', '270'); 

        $selectedBrokerGroupeId = $selectedBrokerGroupe ? $selectedBrokerGroupe->id : null;

        $modalData = [
            'title'         => __('titles.broker.view'),
            'uuid'          => null,
            'data'          => $broker,
            'form_mode'     => 'view',
            'accountGroups' => $accountGroups,
            'units' => $units,
            'countries' => $countries,
            'states' => $states,
            'selected_broker_group_id' => $selectedBrokerGroupeId,
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-broker', compact('modalData'))->render(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Account $broker): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $broker->load(['bankDetail','taxDetail','preference','currentYearBalance']);

        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId, ['name', 'id', 'code']);
        $countries = $this->commonRepository->getCountries(['name', 'id']);
        $states = $this->commonRepository->getStates(['name', 'id']);
        $units = $this->commonRepository->getUnits($this->companyId, ['name', 'id']);

        // dd($accountGroups->toArray());

        $selectedBrokerGroupe = $accountGroups->firstWhere('code', '270'); 

        $selectedBrokerGroupeId = $selectedBrokerGroupe ? $selectedBrokerGroupe->id : null;

        $modalData = [
            'title'         => __('titles.broker.view'),
            'uuid'          => $broker->uuid,
            'data'          => $broker,
            'form_mode'     => 'edit',
            'accountGroups' => $accountGroups,
            'units' => $units,
            'countries' => $countries,
            'states' => $states,
            'selected_broker_group_id' => $selectedBrokerGroupeId,
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-broker', compact('modalData'))->render(),
        ]);
    }


    /** Update account */
    public function update(UpdateBrokerRequest $request, Account $broker): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['financial_year_id'] = $this->financialYearId;

            $updated = $this->repository->update($broker, $validated);

            return AjaxResponse::success(message : __('messages.broker.updated'),data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

     /** Delete account */
    public function destroy(Request $request, Account $broker): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {
            $this->repository->delete($broker);

            return AjaxResponse::success(message: __('messages.broker.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(message : __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

    /** List (DataTable) */
    public function list(): JsonResponse
    {
        $data = $this->repository->all(
            columns: ['*'],
            with: ['creator:id,name', 'updater:id,name','accountGroup:id,name','currentYearBalance'],
            filters: ['company_id' => $this->companyId, 'party_type' => ['broker']],
            scopes: [
               fn($query) => $query->status() 
           ],
            orderBy: 'name'
        );
        
        return $this->dataTable->getData($data);
    }
}

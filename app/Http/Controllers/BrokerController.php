<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Models\Broker;
use App\Repositories\BrokerRepository;
use App\Repositories\CommonRepository;
use App\Services\DataTables\BrokerDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class BrokerController extends Controller
{ 
    protected BrokerRepository $repository;
    protected CommonRepository $commonRepository;
    protected BrokerDataTable $dataTable;
    
    protected int $companyId;
    protected int $financialYearId;

    public function __construct(BrokerRepository $repository, BrokerDataTable $dataTable, CommonRepository $commonRepository)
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
       
        $accountGroups = $this->commonRepository->getAccountGroups($this->companyId,['name','id']);
        $countries = $this->commonRepository->getCountries(['name','id']);
        $states = $this->commonRepository->getStates(['name','id']);
        $units = $this->commonRepository->getUnits($this->companyId,['name','id']);
        

        $modalData = [
            'title'        => __('titles.broker.add'),
            'uuid'         => Str::uuid(),
            'data'         => null,
            'form_mode'    => 'create',
            'accountGroups' => $accountGroups,
            'units' => $units,
            'countries' => $countries,
            'states' => $states,
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-broker', compact('modalData'))->render(),
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Broker $broker)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Broker $broker)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Broker $broker)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Broker $broker)
    {
        //
    }
}

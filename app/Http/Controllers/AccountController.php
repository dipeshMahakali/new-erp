<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use Illuminate\Routing\Controller;
use App\Models\Account;
use App\Repositories\AccountRepository;
use App\Services\DataTables\AccountDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    protected AccountRepository $repository;
    protected AccountDataTable $dataTable;
    protected int $companyId;

    public function __construct(AccountRepository $repository, AccountDataTable $dataTable)
    {
        // Permissions
        $this->middleware('permission:accounts.list')->only(['index', 'list']);
        $this->middleware('permission:accounts.create')->only(['create', 'store']);
        $this->middleware('permission:accounts.update')->only(['edit', 'update']);
        $this->middleware('permission:accounts.delete')->only(['destroy']);
        $this->middleware('permission:accounts.restore')->only(['restore']);

        $this->repository = $repository;
        $this->dataTable  = $dataTable;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = session('company_id');
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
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

        $parentGroups = $this->repository->getParentGroups($this->companyId);

        $modalData = [
            'title'        => __('titles.account.add'),
            'uuid'         => Str::uuid(),
            'data'         => null,
            'form_mode'    => 'create',
            'parentGroups' => $parentGroups,
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-account', compact('modalData'))->render(),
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
    public function show(Account $account)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Account $account)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Account $account)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreAccountGroupRequest;
use App\Http\Requests\UpdateAccountGroupRequest;
use App\Models\AccountGroup;
use App\Repositories\AccountGroupRepository;
use App\Services\DataTables\AccountGroupDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccountGroupController extends Controller
{
    protected AccountGroupRepository $repository;
    protected AccountGroupDataTable $dataTable;
    protected int $companyId;

    public function __construct(AccountGroupRepository $repository, AccountGroupDataTable $dataTable)
    {
        // Permissions
        $this->middleware('permission:account_group.list')->only(['index', 'list']);
        $this->middleware('permission:account_group.create')->only(['create', 'store']);
        $this->middleware('permission:account_group.update')->only(['edit', 'update']);
        $this->middleware('permission:account_group.delete')->only(['destroy']);
        $this->middleware('permission:account_group.restore')->only(['restore']);

        $this->repository = $repository;
        $this->dataTable  = $dataTable;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = session('company_id');
            return $next($request);
        });
    }

    /** Show index page */
    public function index(): View
    {
        return view('pages.masters.account-group.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $parentGroups = $this->repository->getParentGroups($this->companyId);

        $modalData = [
            'title'        => __('titles.account_group.add'),
            'uuid'         => Str::uuid(),
            'data'         => null,
            'form_mode'    => 'create',
            'parentGroups' => $parentGroups,
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-account-group', compact('modalData'))->render()],
            code: 200
        );
    }

    /** Store new record */
    public function store(StoreAccountGroupRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['parent_id'] = $request->parent_id == 0 ? null : $request->parent_id;
            $validated['company_id'] = $this->companyId;

            $accountGroup = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.account_group.created'), data: $accountGroup, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'), errors: $e->getMessage());
        }
    }

    /** Load View Modal */
    public function show(Request $request, AccountGroup $accountGroup): JsonResponse
    {
           if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $parentGroups = $this->repository->getParentGroups($this->companyId);

        $modalData = [
            'title'        => __('titles.account_group.view'),
            'uuid'         => $accountGroup->uuid,
            'data'         => $accountGroup,
            'form_mode'    => 'view',
            'parentGroups' => $parentGroups,
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-account-group', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, AccountGroup $accountGroup): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $parentGroups = $this->repository->getParentGroups($this->companyId, $accountGroup->id);

        $modalData = [
            'title'        => __('titles.account_group.edit'),
            'uuid'         => $accountGroup->uuid,
            'data'         => $accountGroup,
            'form_mode'    => 'edit',
            'parentGroups' => $parentGroups,
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data : [
            'html' => view('_partials._modals.master.modal-account-group', compact('modalData'))->render(),
        ]);
    }

    /** Update record */
    public function update(UpdateAccountGroupRequest $request, AccountGroup $accountGroup): JsonResponse
    {
        try {

            $validated = $request->validated();
            $validated['parent_id'] = $request->parent_id == 0 ? null : $request->parent_id;

            $updated = $this->repository->update($accountGroup, $validated);

            return AjaxResponse::success(__('messages.account_group.updated'), $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** Delete record */
    public function destroy(Request $request, AccountGroup $accountGroup): JsonResponse
    {
           if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {

            if ($this->repository->hasAccounts($accountGroup)) {
                return AjaxResponse::error(message : __('messages.account_group.has_accounts'));
            }

            if ($this->repository->hasChildren($accountGroup)) {
                return AjaxResponse::error(message : __('messages.account_group.has_children'));
            }

            $this->repository->delete($accountGroup);

            return AjaxResponse::success(message : __('messages.account_group.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(message : __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

    /** Restore record */
    public function restore(Request $request, string $uuid): JsonResponse
    {
           if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid);
            return AjaxResponse::success(message: __('messages.account_group.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

    /** List (DataTable) */
    public function list(): JsonResponse
    {
        $data = $this->repository->all(
            columns: ['*'],
            with: ['creator:id,name', 'updater:id,name'],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status() 
            ],
            orderBy: 'name'
        );
        
        return $this->dataTable->getData($data);
    }
}

<?php

namespace App\Http\Controllers;

use App\DataTables\AccountGroupDataTable;
use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreAccountGroupRequest;
use App\Http\Requests\UpdateAccountGroupRequest;
use App\Models\AccountGroup;
use App\Repositories\AccountGroupRepository;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccountGroupController extends Controller
{

    protected AccountGroupRepository $repository;
    protected int $companyId;

    public function __construct(AccountGroupRepository $repository)
    {
        $this->repository = $repository;
        $this->companyId = session('company_id');
    }

    /** List (DataTable) */
    public function index(AccountGroupDataTable $dataTable)
    {
        return $dataTable->render('pages.masters.account-group.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $parentGroups = $this->repository->getParentGroups($this->companyId);

        $modalData = [
            "title"         => __('titles.account_group.add'),
            "uuid"          => Str::uuid(),
            "data"          => null,
            "formMode"      => 'create',
            "parentGroups"  => $parentGroups,
        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-account-group', compact('modalData'))->render(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccountGroupRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $code = $this->generateCode($this->companyId, $validated['type']);
            $validated['code'] = $code;
            $validated['uuid'] = $request->uuid;

            $accountGroup = $this->repository->store($validated);

            return AjaxResponse::success(__('messages.account_group.created'), $accountGroup, 201);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

   /** Load View Modal */
    public function show(Request $request, AccountGroup $accountGroup): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $parentGroups = $this->repository->getParentGroups($this->companyId);
        
        $modalData = [
            "title" => __('titles.account_group.view'),
            "uuid" => $accountGroup->uuid,
            "data" => $accountGroup,
            'form_mode' => 'view',
            "parentGroups"  => $parentGroups,
        ];

        return AjaxResponse::success(__('message.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-account-group', compact('modalData'))->render(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
      /** Load Edit Modal */
      public function edit(Request $request, AccountGroup $accountGroup): JsonResponse
      {
          if (!$request->ajax()) {
              return AjaxResponse::error(__('messages.request.type'));
          }
          
          $parentGroups = $this->repository->getParentGroups($this->companyId);

          $modalData = [
              "title" => __('titles.account_group.edit'),
              "uuid" => $accountGroup->uuid,
              "data" => $accountGroup,
              'form_mode' => 'edit',
              "parentGroups"  => $parentGroups,
          ];
  
          return AjaxResponse::success(__('message.modal.load_success'), [
              'html' => view('_partials._modals.master.modal-account-group', compact('modalData'))->render(),
          ]);
      }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAccountGroupRequest $request, AccountGroup $accountGroup)
    {
        $validated = $request->validated();

        try {
            // Update using repository
            $updated = $this->repository->update($accountGroup, $validated);

            return AjaxResponse::success(
                __('messages.account_group.updated'),
                $updated
            );
        } catch (Exception $e) {
            return AjaxResponse::error(
                __('messages.common.unexpected_error'),
                $e->getMessage()
            );
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, AccountGroup $accountGroup):JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            $this->repository->delete($accountGroup);
            return AjaxResponse::success(__('messages.account_group.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /**
     * Generate next account group code based on type and company
     */
    private function generateCode(int $companyId, string $type): string
    {
        
        $prefixes = [
            'asset'     => 1000000,
            'liability' => 2000000,
            'income'    => 3000000,
            'expense'   => 4000000,
        ];

        $start = $prefixes[$type];

        
        $lastCode = AccountGroup::where('company_id', $companyId)
            ->where('type', $type)
            ->max('code');

        if ($lastCode) {
            return (string) ((int)$lastCode + 1);
        }

        // First code in that type range
        return (string) ($start + 1);
    }
}

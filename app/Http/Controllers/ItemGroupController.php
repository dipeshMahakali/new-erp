<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Helpers\AjaxResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use App\Http\Requests\StoreItemGroupRequest;
use App\Http\Requests\UpdateItemGroupRequest;
use App\Repositories\ItemGroupRepository;
use App\Services\DataTables\ItemGroupDataTable;
use Exception;
use Illuminate\Routing\Controller;

class ItemGroupController extends Controller
{
    protected ItemGroupRepository $repository;
    protected ItemGroupDataTable $dataTable;
    protected int $companyId;

    public function __construct(ItemGroupRepository $repository, ItemGroupDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:item_group.list')->only(['index', 'list']);
        $this->middleware('permission:item_group.create')->only(['create', 'store']);
        $this->middleware('permission:item_group.update')->only(['edit', 'update']);
        $this->middleware('permission:item_group.delete')->only('destroy');
        $this->middleware('permission:item_group.restore')->only('restore');

        $this->repository = $repository;
        $this->dataTable = $dataTable;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = (int) session('company_id');
            return $next($request);
        });
    }
    /** Index Page */
    public function index(): View
    {
        return view('pages.masters.item-group.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.item_group.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-item-group', compact('modalData'))->render()],
            code: 200
        );

    }

    /** Store */
    public function store(StoreItemGroupRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;
            $itemGroup = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.item_group.created'), data: $itemGroup, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'), 
                errors: $e->getMessage()
            );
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

    /** Load View Modal */
    public function show(Request $request, ItemGroup $itemGroup): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.item_group.view'),
            'uuid'          => null,
            'data'      => $itemGroup,
            'form_mode' => 'view',
        ];
        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-item-group', compact('modalData'))->render()],
            code: 200
        );
    }

    /** Load Edit Modal */
    public function edit(Request $request, ItemGroup $itemGroup): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.item_group.edit'),
            'uuid'      => $itemGroup->uuid,
            'data'      => $itemGroup,
            'form_mode' => 'edit',
        ];

        return AjaxResponse::success(
            message: __('messages.modal.load_success'),
            data: ['html' => view('_partials._modals.master.modal-item-group', compact('modalData'))->render()],
            code: 200
        );
    }

    /** Update */
    public function update(UpdateItemGroupRequest $request, ItemGroup $itemGroup): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($itemGroup, $validated);

            return AjaxResponse::success(
                message: __('messages.item_group.updated'),
                data: $updated,
                code: 200
            );
            
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'), 
                errors: $e->getMessage()
            );
        }
    }

    /** Delete */
    public function destroy(Request $request, ItemGroup $itemGroup): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(
                message: __('messages.request.type'), 
            );
        }

        // if ($this->repository->hasItems($itemGroup)) {
        //     return AjaxResponse::error(
        //         message: __('messages.item_group.has_items'), 
        //     );
        // }

        try {
            $this->repository->delete($itemGroup);

            return AjaxResponse::success(message: __('messages.item_group.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(
                message: __('messages.common.unexpected_error'), 
                errors: $e->getMessage()
            );
        }
    }
}

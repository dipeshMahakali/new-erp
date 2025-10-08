<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreGodownRequest;
use App\Http\Requests\UpdateGodownRequest;
use App\Models\Godown;
use App\Repositories\GodownRepository;
use App\Repositories\CommonRepository;
use App\Services\DataTables\GodownDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GodownController extends Controller
{
    protected GodownRepository $repository;
    protected CommonRepository $commonRepository;
    protected GodownDataTable $dataTable;
    protected int $companyId;

    public function __construct(GodownRepository $repository, GodownDataTable $dataTable,  CommonRepository $commonRepository)
    {
        // Apply middleware for permissions
        $this->middleware('permission:godown.list')->only(['index', 'list']);
        $this->middleware('permission:godown.create')->only(['create', 'store']);
        $this->middleware('permission:godown.update')->only(['edit', 'update']);
        $this->middleware('permission:godown.delete')->only('destroy');
        $this->middleware('permission:godown.restore')->only('restore');

        $this->repository = $repository;
        $this->commonRepository = $commonRepository;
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
        return view('pages.masters.godown.index');
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $destination_id = $this->commonRepository->getDestinations($this->companyId);

        $modalData = [
            'title'     => __('titles.godown.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
            'destination_id' => $destination_id,         
        ];
        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-godown', compact('modalData'))->render(),
        ]);
    }

    /** Store */
    public function store(StoreGodownRequest $request): JsonResponse
    {        
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;           
            $godown = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.godown.created'), data: $godown, code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'), errors: $e->getMessage());
        }
    }



    /** Load View Modal */
    public function show(Request $request, Godown $godown): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $destination_id = $this->commonRepository->getDestinations($this->companyId);

        $modalData = [
            'title'     => __('titles.godown.view'),
            'uuid'      => null,
            'data'      => $godown,
            'form_mode' => 'view',
            'destination_id' => $destination_id,          
        ];
        // dd($modalData);

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-godown', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, Godown $godown): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $destination_id = $this->commonRepository->getDestinations($this->companyId);

        $modalData = [
            'title'     => __('titles.godown.edit'),
            'uuid'      => $godown->uuid,
            'data'      => $godown,
            'form_mode' => 'edit',
            'destination_id' => $destination_id,           
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-godown', compact('modalData'))->render(),
        ]);
    }

    /** Update */
    public function update(UpdateGodownRequest $request, Godown $godown): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($godown, $validated);

            return AjaxResponse::success(message: __('messages.godown.updated'), data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'), errors: $e->getMessage());
        }
    }

    /** Delete */
    public function destroy(Request $request, Godown $godown): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        // if ($this->repository->canDelete($godown)) {
        //     return AjaxResponse::error(message: __('messages.godown.delete_error'));
        // }

        try {
            $this->repository->delete($godown);
            return AjaxResponse::success(message: __('messages.godown.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'), errors: $e->getMessage());
        }
    }

    /** Restore */
    public function restore(Request $request, string $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid);
            return AjaxResponse::success(__('messages.godown.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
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
            orderBy: 'godown_name'
        );

        return $this->dataTable->getData($data);
    }
}

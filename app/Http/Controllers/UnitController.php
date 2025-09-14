<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Models\Unit;
use App\Repositories\UnitRepository;
use App\Services\DataTables\UnitDataTable;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UnitController extends Controller
{
    protected UnitRepository $repository;
    protected UnitDataTable $dataTable;
    protected int $companyId;

    public function __construct(UnitRepository $repository, UnitDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:unit.list')->only(['index', 'list']);
        $this->middleware('permission:unit.create')->only(['create', 'store']);
        $this->middleware('permission:unit.update')->only(['edit', 'update']);
        $this->middleware('permission:unit.delete')->only('destroy');
        $this->middleware('permission:unit.restore')->only('restore');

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
        return view('pages.masters.unit.index');
    }

        /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.unit.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'form_mode' => 'create',
        ];
        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-unit', compact('modalData'))->render(),
        ]);
    }

      /** Store */
    public function store(StoreUnitRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['uuid'] = $request->uuid;
            $validated['company_id'] = $this->companyId;

            $unit = $this->repository->createWithNextCode($validated);

            return AjaxResponse::success(__('messages.unit.created'), $unit, 201);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }



    /** Load View Modal */
    public function show(Request $request, Unit $unit): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.unit.view'),
            'uuid'      => null,
            'data'      => $unit,
            'form_mode' => 'view',
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-unit', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, Unit $unit): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.tax_category.edit'),
            'uuid'      => $unit->uuid,
            'data'      => $unit,
            'form_mode' => 'edit',
        ];

        return AjaxResponse::success(__('messages.modal.load_success'), [
            'html' => view('_partials._modals.master.modal-unit', compact('modalData'))->render(),
        ]);
    }

   /** Update */
    public function update(UpdateUnitRequest $request, Unit $unit): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($unit, $validated);

            return AjaxResponse::success(__('messages.unit.updated'), $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

       /** Delete */
    public function destroy(Request $request, Unit $unit): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        if ($this->repository->hasMainUnitConversion($unit)) {
            return AjaxResponse::error(__('messages.unit.has_unit_conversion'));
        }

        if ($this->repository->hasSubUnitConversion($unit)) {
            return AjaxResponse::error(__('messages.unit.has_unit_conversion'));
        }

        try {
            $this->repository->delete($unit);
            return AjaxResponse::success(__('messages.unit.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

     /** Restore */
    public function restore(Request $request, string $uuid): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(__('messages.request.type'));
        }

        try {
            $this->repository->restoreByUuid($uuid);
            return AjaxResponse::success(__('messages.unit.restored'));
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

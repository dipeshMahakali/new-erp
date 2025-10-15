<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreUnitConversionRequest;
use App\Http\Requests\UpdateUnitConversionRequest;
use App\Repositories\CommonRepository;
use App\Models\UnitConversion;
use App\Repositories\UnitConversionRepository;
use App\Services\DataTables\UnitConversionDataTable;
use Exception;
use GuzzleHttp\Psr7\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UnitConversionController extends Controller
{
    protected UnitConversionRepository $repository;
    protected CommonRepository $commonRepository;
    protected UnitConversionDataTable $dataTable;
    protected int $companyId;

    public function __construct(UnitConversionRepository $repository, UnitConversionDataTable $dataTable,  CommonRepository $commonRepository)
    {
        // Apply middleware for permissions
        $this->middleware('permission:unit_conversion.list')->only(['index', 'list']);
        $this->middleware('permission:unit_conversion.create')->only(['create', 'store']);
        $this->middleware('permission:unit_conversion.update')->only(['edit', 'update']);
        $this->middleware('permission:unit_conversion.delete')->only('destroy');
        $this->middleware('permission:unit_conversion.restore')->only('restore');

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
        return view('pages.masters.unit-conversion.index');
    }

        /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }
        $units = $this->commonRepository->getUnits($this->companyId,['name','id']);

        $modalData = [
            'title'     => __('titles.unit_conversion.add'),
            'uuid'      => Str::uuid(),
            'data'      => null,
            'units'     => $units,
            'form_mode' => 'create',
        ];
        return AjaxResponse::success(message:__('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-unit-conversion', compact('modalData'))->render(),
        ]);
    }

      /** Store */
    public function store(StoreUnitConversionRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['company_id'] = $this->companyId;

            $unitConversion = $this->repository->create($validated);

            return AjaxResponse::success(message: __('messages.unit_conversion.created'),data: $unitConversion,code: 201);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }



    /** Load View Modal */
    public function show(Request $request, UnitConversion $unitConversion): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $units = $this->commonRepository->getUnits($this->companyId,['name','id']);

        $modalData = [
            'title'     => __('titles.unit_conversion.view'),
            'uuid'      => null,
            'data'      => $unitConversion,
             'units'     => $units,
            'form_mode' => 'view',
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-unit-conversion', compact('modalData'))->render(),
        ]);
    }

    /** Load Edit Modal */
    public function edit(Request $request, UnitConversion $unitConversion): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }
        $units = $this->commonRepository->getUnits($this->companyId,['name','id']);

        $modalData = [
            'title'     => __('titles.unit_conversion.edit'),
            'uuid'      => $unitConversion->uuid,
            'data'      => $unitConversion,
             'units'     => $units,
            'form_mode' => 'edit',
        ];

        return AjaxResponse::success(message: __('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-unit-conversion', compact('modalData'))->render(),
        ]);
    }

   /** Update */
    public function update(UpdateUnitConversionRequest $request, UnitConversion $unitConversion): JsonResponse
    {
        try {
            $validated = $request->validated();
            $updated = $this->repository->update($unitConversion, $validated);

            return AjaxResponse::success(message: __('messages.unit_conversion.updated'),data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

       /** Delete */
    public function destroy(Request $request, UnitConversion $unitConversion): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        // if ($this->repository->hasAccounts($unitConversion)) {
        //     return AjaxResponse::error(__('messages.tax_category.has_accounts'));
        // }

        try {
            $this->repository->delete($unitConversion);
            return AjaxResponse::success(message:__('messages.unit_conversion.deleted'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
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
            return AjaxResponse::success(message: __('messages.unit_conversion.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

     /** List (DataTable) */
    public function list(): JsonResponse
    {
        $data = $this->repository->all(
            columns: ['*'],
            with: ['creator:id,name', 'updater:id,name','mainUnit:id,name', 'subUnit:id,name'],
            filters: ['company_id' => $this->companyId],
            scopes: [
                fn($query) => $query->status() 
            ],
            orderBy: 'id'
        );
        
        return $this->dataTable->getData($data);
    }
}

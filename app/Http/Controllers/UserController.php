<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\DataTables\UserDataTable;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    protected UserDataTable $dataTable;
    protected UserRepository $repository;
    // protected int $companyId;
    public function __construct(UserRepository $repository, UserDataTable $dataTable)
    {
        // Apply middleware for permissions
        $this->middleware('permission:user.list')->only(['index', 'list']);
        $this->middleware('permission:user.create')->only(['create', 'store']);
        $this->middleware('permission:user.update')->only(['edit', 'update']);
        $this->middleware('permission:user.delete')->only('destroy');
        $this->middleware('permission:user.restore')->only('restore');

        $this->repository = $repository;
        $this->dataTable = $dataTable;
    }

    /** Index Page */
    public function index()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('pages.user.index', ['pageConfigs' => $pageConfigs]);
    }

    /** Load Create Modal */
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title' => __('titles.user.add'),
            'uuid' => Str::uuid(),
            'data' => null,
            'form_mode' => 'create',
        ];
      
        return AjaxResponse::success(message: __('messages.modal.load_success'), data: [
            'html' => view('_partials._modals.master.modal-user', compact('modalData'))->render(),
        ]);
    }

     /** Load View Modal */
    public function show(Request $request, User $user): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.user.view'),
            'uuid'      => null,
            'data'      => $user,
            'form_mode' => 'view',
        ];

        return AjaxResponse::success(message:__('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-user', compact('modalData'))->render(),
        ]);
    }

   
   /** Store */
    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $user = $this->repository->create($validated);
            // $validated['uuid'] = (string) Str::uuid();


            return AjaxResponse::success(message: __('messages.user.created'),data: $user);
        } catch (Exception $e) {
            return AjaxResponse::error(message: __('messages.common.unexpected_error'),errors: $e->getMessage());
        }
    }

        /** Load Edit Modal */
    public function edit(Request $request, User $user): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }

        $modalData = [
            'title'     => __('titles.user.edit'),
            'id'      => $user->id,
            'data'      => $user,
            'form_mode' => 'edit',
        ];

        return AjaxResponse::success(message:__('messages.modal.load_success'),data: [
            'html' => view('_partials._modals.master.modal-user', compact('modalData'))->render(),
        ]);
    }

     /** Update */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        
        try {
            $validated = $request->validated();
            
            $updated = $this->repository->update($user, $validated);

            return AjaxResponse::success(message: __('messages.user.updated'),data: $updated);
        } catch (Exception $e) {
            return AjaxResponse::error(message:__('messages.common.unexpected_error'),errors: $e->getMessage());
        }
        
    }

          /** Delete */
    public function destroy(Request $request, User $user): JsonResponse
    {
       if (!$request->ajax()) {
            return AjaxResponse::error(message: __('messages.request.type'));
        }


        try {
            $this->repository->delete($user);
            return AjaxResponse::success(message: __('messages.user.deleted'));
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
            return AjaxResponse::success(__('messages.user.restored'));
        } catch (Exception $e) {
            return AjaxResponse::error(__('messages.common.unexpected_error'), $e->getMessage());
        }
    }

    /** List (DataTable) */
      public function list(): JsonResponse
    {
        $data = $this->repository->all(
            columns: ['*'],            
            orderBy: 'name'
        );

        return $this->dataTable->getData($data);
    }

}

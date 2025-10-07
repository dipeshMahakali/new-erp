<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Models\Account;
use App\Repositories\ItemRepository;
use App\Repositories\AccountRepository;
use App\Services\LookupService;
use App\Services\MasterDataService;
use Illuminate\Routing\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class LookupController extends Controller
{
    protected int $companyId;
    protected LookupService $lookupService;

    public function __construct(LookupService $lookupService)
    {
        $this->lookupService = $lookupService;

        // Get company ID from session
        $this->middleware(function ($request, $next) {
            $this->companyId = (int) session('company_id');
            return $next($request);
        });
    }

    public function item(Request $request): JsonResponse
    {
        try {
            if (!$request->filled('id')) {
                return AjaxResponse::error(message: 'Item ID is missing.');
            }

            $item = $this->lookupService->getItemData($this->companyId, (int) $request->id);

            if (!$item) {
                return AjaxResponse::error(message: __('messages.common.data_not_found'));
            }

            return AjaxResponse::success(message: __('messages.common.data_found'), data:  $item);
        } catch (\Throwable $e) {

            return AjaxResponse::error(message: __('messages.common.something_went_wrong'), errors: $e->getMessage());
        }
    }


    public function account(Request $request): JsonResponse
    {
        try {

            if (!$request->filled('id')) {
                return AjaxResponse::error(message: __('Account ID is missing.'));
            }

            $account = $this->lookupService->getAccount($this->companyId, (int) $request->id);

            if (!$account) {
                return AjaxResponse::error(message: __('messages.common.data_not_found'));
            }

            return AjaxResponse::success(message: __('messages.common.data_found'), data: $account);
        } catch (\Throwable $e) {

            return AjaxResponse::error(message: __('messages.common.data_found'), errors : $e->getMessage());
        }
    }
}

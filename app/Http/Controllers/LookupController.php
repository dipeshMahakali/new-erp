<?php

namespace App\Http\Controllers;

use App\Helpers\AjaxResponse;
use App\Models\Account;
use App\Repositories\ItemRepository;
use App\Repositories\AccountRepository;
use App\Services\MasterDataService;
use Illuminate\Routing\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class LookupController extends Controller
{
    protected int $companyId;
    protected MasterDataService $masterService;
    protected ItemRepository $itemRepository;
    protected AccountRepository $accountRepository;

    public function __construct(MasterDataService $masterService, ItemRepository $itemRepository, AccountRepository $accountRepository)
    {
        $this->masterService = $masterService;
        $this->itemRepository = $itemRepository;
        $this->accountRepository = $accountRepository;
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

            $item = $this->itemRepository->find(
                id: (int) $request->id,
                with: ['taxCategory', 'unit'],
                filter: ['company_id' => $this->companyId]
            );


            if (!$item) {
                return AjaxResponse::error(message: __('messages.common.data_not_found'));
            }

            $data = [
                'name' => $item->name ?? null,
                'tax_category_name' => $item->taxCategory->name ?? null,
                'cgst' => $item->taxCategory->cgst ?? 0,
                'sgst' => $item->taxCategory->sgst ?? 0,
                'igst' => $item->taxCategory->igst ?? 0,
                'unit_name' => $item->unit->name ?? null,
            ];

            return AjaxResponse::success(message: __('messages.common.data_found'), data: $data);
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

            $account = $this->accountRepository->find(
                id: (int) $request->id,
                with: ['bankDetail', 'taxDetail', 'preference', 'currentYearBalance'],
                filter: ['company_id' => $this->companyId]
            );

            if (!$account) {
                return AjaxResponse::error(message: __('messages.common.data_not_found'));
            }

            $data = [
                'name' => $account->name ?? null,
                'account_transaction_type' => ($account->state_id ?? null) === session('company_state_id')
                    ? Account::LOCAL
                    : Account::INTERSTATE,
                'city' => $account->city ?? null
            ];

            return AjaxResponse::success(message: __('messages.common.data_found'), data: $data);
        } catch (\Throwable $e) {

            return AjaxResponse::error(message: __('messages.common.something_went_wrong'));
        }
    }
}

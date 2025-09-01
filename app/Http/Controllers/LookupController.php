<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\TaxCategory;
use App\Repositories\AccountGroupRepository;
use App\Repositories\TaxCategoryRepository;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LookupController extends Controller
{
    protected TaxCategoryRepository $taxCategoryRepo;
    protected AccountGroupRepository $accountGroupRepo;
    protected int $companyId;

    public function __construct(TaxCategoryRepository $taxCategoryRepo, AccountGroupRepository $accountGroupRepo)
    {
        $this->taxCategoryRepo = $taxCategoryRepo;
        $this->accountGroupRepo = $accountGroupRepo;
        $this->companyId = session('company_id');    
    }

    public function taxCategories(Request $request): JsonResponse
    {
        $companyId = $this->companyId;

        $items = $this->taxCategoryRepo->getForSelect2(
            $companyId,
            $request->q,
            $request->id
        );

        if ($request->has('id')) {
            return $items->isNotEmpty()
                ? response()->json($items->first())
                : response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'results' => $items
        ]);
    }

    public function taxCategoriesType(Request $request): JsonResponse
    {
        $types = config('constants.tax_category_types');
        $results = [];
        foreach ($types as $key => $value) {
            $results[] = [
                'id' => $key,
                'text' => $value
            ];
        }
        // dd($results);
        return response()->json([
            'results' => $results
        ]);
    }

    public function accountGroupType(Request $request): JsonResponse
    {
        $types = config('constants.account_group_types');
        $results = [];
        foreach ($types as $key => $value) {
            $results[] = [
                'id' => $key,
                'text' => $value
            ];
        }
        // dd($results);
        return response()->json([
            'results' => $results
        ]);
    }

    public function accountParentGroup(Request $request): JsonResponse
    {
        $companyId = $this->companyId;

        $items = $this->accountGroupRepo->getForSelect2AccountParentGroup(
            $companyId,
            $request->q,
            $request->id
        );

        if ($request->has('id')) {
            return $items->isNotEmpty()
                ? response()->json($items->first())
                : response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'results' => $items
        ]);
    }
}

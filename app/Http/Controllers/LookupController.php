<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\TaxCategory;
use App\Repositories\TaxCategoryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LookupController extends Controller
{
    protected TaxCategoryRepository $taxCategoryRepo;

    public function __construct(TaxCategoryRepository $taxCategoryRepo)
    {
        $this->taxCategoryRepo = $taxCategoryRepo;
    }

    public function taxCategories(Request $request)
    {
        $companyId = session('company_id');
        $search = $request->input('q');

        $data = $this->taxCategoryRepo->getForSelect2($companyId, $search);

        return response()->json($data);
    }
}

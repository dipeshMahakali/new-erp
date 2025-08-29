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
        // Handle single item lookup (for preselected values)
        if ($request->has('id') || $request->has('single')) {
            $id = $request->input('id');
            $category = TaxCategory::find($id);
    
            if ($category) {
                return response()->json([
                    'id' => $category->id,
                    'text' => $category->name
                ]);
            }
    
            return response()->json(['error' => 'Item not found'], 404);
        }
    
        $query = TaxCategory::query();
    
        // Handle search
        if ($request->filled('q')) {   // <-- must match JS 'q'
            $query->where('name', 'LIKE', '%' . $request->q . '%');
        }
    
        // Handle dependencies
        if ($request->has('dependency_id')) {
            $query->where('parent_id', $request->dependency_id);
        }
    
        $items = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'text' => $item->name
            ];
        });
    
        return response()->json([
            'results' => $items
        ]);
    }
    
}

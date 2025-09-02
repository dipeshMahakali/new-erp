<?php

namespace App\Http\Controllers;

use App\Repositories\TaxCategoryRepository;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class TaxCategoryExportController extends Controller
{
    protected TaxCategoryRepository $repository;
    protected int $companyId;    

    public function __construct(TaxCategoryRepository $repository)
    {
        // Apply middleware for permissions
        $this->middleware('permission:tax_categories.print')->only('print');
        $this->middleware('permission:tax_categories.export')->only(['export']);

        $this->repository = $repository;

        // Get company ID from session  
        $this->middleware(function ($request, $next) {
            $this->companyId = session('company_id');
            return $next($request);
        });
    }

    public function print(){
        
    }

    public function export(){

    }
}

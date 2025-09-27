<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use App\Repositories\CommonRepository;
use App\Repositories\CompanyRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;; 
use Illuminate\Routing\Controller;

class CompanyController extends Controller
{
    protected CompanyRepository $repository;
    protected CommonRepository $commonRepo;
    // protected TaxCategoryDataTable $dataTable;
    protected int $companyId;

    public function __construct(CompanyRepository $repository,CommonRepository $commonRepo
    // , TaxCategoryDataTable $dataTable
    )
    {
        // Apply middleware for permissions
        $this->middleware('permission:company.list')->only(['index', 'list']);
        $this->middleware('permission:company.create')->only(['create', 'store']);
        $this->middleware('permission:company.update')->only(['edit', 'update']);
        $this->middleware('permission:company.delete')->only('destroy');
        $this->middleware('permission:company.restore')->only('restore');

        $this->repository = $repository;
        $this->commonRepo = $commonRepo;
        // $this->dataTable = $dataTable;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        $states = $this->commonRepo->getStates();
        $countries = $this->commonRepo->getCountries();
        return view('pages.masters.company.index', compact('pageConfigs','states','countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    // JsonResource
    {
        dd($request->all());
        $data = $request->validated();

        $company = Company::create($data);

        // return redirect()->back()->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

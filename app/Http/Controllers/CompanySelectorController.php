<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanySelectorController extends Controller
{


    /**
     * Show the company selection form.
     *
     * @return \Illuminate\View\View
     */
    public function store(Request $request)
    {
        $request->validate(['company_id' => 'required|exists:companies,id']);

        if (!auth()->user()->companies->contains('id', $request->company_id)) {
            abort(403, 'Unauthorized company selection');
        }

        session(['selected_company_id' => $request->company_id]);

        return redirect()->route('dashboard');
    }
}

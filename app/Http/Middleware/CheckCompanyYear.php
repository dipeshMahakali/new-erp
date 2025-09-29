<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckCompanyYear
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('company_id') || !session()->has('financial_year_id')) {
            // redirect if not set
            return redirect()->route('company-selection.index')
                             ->with('error', 'Please select a company and year first.');
        }

        return $next($request);
    }
}

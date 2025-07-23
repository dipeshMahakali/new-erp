<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    public function states(Request $request)
    {
        $term = $request->input('term');
        return State::where('name', 'like', "%$term%")
            ->select('id', 'name as text')
            ->limit(10)
            ->get();
    }
}

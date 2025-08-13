<?php

namespace App\Http\Controllers\Site;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PoliciesController extends Controller
{
    public function index(Request $request)
    {
        return view('site.policies.index');
    }
}

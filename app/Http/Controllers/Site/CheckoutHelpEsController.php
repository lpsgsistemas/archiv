<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutHelpEsController extends Controller
{
    public function index(Request $request)
    {
        $type = 'Help Es';

        return view('site.checkout_help_es.index', compact('type'));
    }

}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutTrainingsController extends Controller
{
    public function index(Request $request)
    {
        $type = 'Treinamento';

        return view('site.checkout_trainings.index', compact('type'));
    }

}

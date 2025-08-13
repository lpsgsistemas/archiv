<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientsController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.clients.index');
    }

    public function create(Request $request)
    {
        return view('admin.clients.form');
    }

    public function edit(Request $request, $id)
    {
        return view('admin.clients.form', compact('id'));
    }
}

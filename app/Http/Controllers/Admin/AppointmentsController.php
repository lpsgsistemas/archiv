<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.appointments.index');
    }

    public function create(Request $request)
    {
        return view('admin.appointments.form');
    }

    public function edit(Request $request, $id)
    {
        return view('admin.appointments.form', compact('id'));
    }

    public function details(Request $request, $id)
    {
        $result = Appointment::whereId($id)
        ->first();

        if (!$result) {
            abort(404);
        }

        if ($result && !is_null($result->payment_order_id)) {
            // consultar pedidos
            if($result->type == 'Help Es'){
                $res = Http::withBasicAuth(env('PAGARME_KEY'), '')->get('https://api.pagar.me/core/v5/orders/' . $result->payment_order_id);

                if ($res->successful()) {
                    $result->update([
                        'payment_status' => $res->object()->status,
                        'payment_has_charge' => isset($res->object()->charges)
                    ]);
                }
            }

            // consultar assinaturas
            else{
                $res = Http::withBasicAuth(env('PAGARME_KEY'), '')->get('https://api.pagar.me/core/v5/subscriptions/' . $result->payment_order_id);
                if ($res->successful()) {
                    $result->update([
                        'payment_status' => $res->object()->status,
                        'payment_has_charge' => isset($res->object()->charges)
                    ]);
                }
            }
        }

        return view('admin.appointments.details', compact('result'));
    }
}

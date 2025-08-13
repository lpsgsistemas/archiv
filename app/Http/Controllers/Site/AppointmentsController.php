<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('order_id')){
            $orderId = $request->get('order_id');

            $appointment = Appointment::where('payment_order_id', $request->get('order_id'))->first();

            // Consultando e atualizando status do pedido
            if ($appointment) {
                $res = Http::withBasicAuth(env('PAGARME_KEY'), '')->get('https://api.pagar.me/core/v5/'.
                ($appointment->type == 'Help Es' ? 'orders/' : 'subscriptions/'). $orderId);

                if ($res->successful()) {
                    $appointment->update([
                        'payment_status' => $res->object()->status,
                        'payment_has_charge' => isset($res->object()->charges)
                    ]);
                }
            }
            else{
                abort(404);
            }
        }
        else{
            abort(404);
        }

        return view('site.appointments.index', compact('appointment'));
    }
}

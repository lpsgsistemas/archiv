<?php

namespace App\Http\Livewire\Site\Component\Appointment;

use App\Mail\ConfirmAppointment;
use App\Mail\LeadAppointment;
use App\Models\Appointment;
use Carbon\Carbon;
use Cow\AdminSetup\Models\FormLog;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Index extends Component
{
    public $step, $appointment, $agenda, $availableDates;

    protected $listeners = ['confirmedStepFour', 'emitDatalayer'];

    protected $rules = [
        'agenda.datetime' => 'required',
    ];

    protected $messages = [
        'agenda.*.required' => 'Por favor, selecione uma opção.',
    ];

    public function mount()
    {
        $this->getAvailableDates();

        if(is_null($this->appointment->datetime)){
            $this->step = 4;

        }
        else{
            $this->step = 5;
        }
    }

    public function render()
    {
        return view('livewire.site.component.appointment.index');
    }

    /**
    * Etapa 4 do formulário: Disparando diálogo de confirmação após a data escolhida
    *
    */
    public function submitStepFour()
    {
        $this->validate();

        $date = Carbon::create($this->agenda['datetime']);

        $this->dispatchBrowserEvent('confirm-date', ['date' => $date->format('d/m/Y'), 'time' => $date->format('H:i')]);

    }

    /**
    * Etapa 4.1 do formulário: Agendando a data escolhida
    *
    */
    public function confirmedStepFour()
    {
        $this->appointment->update([
            'datetime' => $this->agenda['datetime'],
        ]);

        Mail::to($this->appointment->client->email)->send(new ConfirmAppointment($this->appointment));

        if (setting('mail.received.address.appointment')) {
            $to = setting('mail.received.address.appointment');

            $mail = Mail::to($to);

            if(setting('mail.received_cc.address.appointment')){
                $cc = explode(',', setting('mail.received_cc.address.appointment'));

                if (is_array($cc) && count(array_filter($cc)) > 0 && !in_array($to, $cc)) $mail->cc($cc);
            }

            $mail->send(new LeadAppointment($this->appointment, $this->appointment->client));
        }
        else{
            $form['errors'] = "Não foi possível enviar o e-mail. Verifique as configurações para 'mail.received.address.appointment' ou 'mail.received_cc.address.appointment'.";

            $log = [
                'type' => 'form_appointment',
                'json' => json_encode(array_merge($this->appointment->toArray(), $form))
            ];

            FormLog::create($log);
        }

        $this->step = 5;
    }

    /**
    * Emitindo datalayer com os dados da compra
    *
    */
    public function emitDatalayer()
    {
        $dataLayer = [
            'event' => 'purchase',
            'identificador' => 'checkout_4_compra_confirmada',
            'order_id' => $this->appointment->payment_order_id,
            'name' => $this->appointment->client->name,
            'phone' => $this->appointment->client->phone,
            'email' => $this->appointment->client->email,
            'contact_via' => $this->appointment->client->contact_via,
            'title' => $this->appointment->title,
            'message' => $this->appointment->message,
            'type' => $this->appointment->type,
            'product' => $this->appointment->product,
            'value' => $this->appointment->product_value,
            'payment_status' => $this->appointment->payment_status,
        ];

        $this->dispatchBrowserEvent('dataLayer', ['dataLayer' => $dataLayer]);

        if($this->appointment->type == 'Treinamento'){
            $this->dispatchBrowserEvent('dataLayer', ['dataLayer' => [
                'event' => 'compra_treinamentos'
            ]]);
        }
        else{
            $this->dispatchBrowserEvent('dataLayer', ['dataLayer' => [
                'event' => 'compra_helpes'
            ]]);
        }
    }

    /**
    * Carregar datas disponíveis para agendamento
    *
    */
    public function getAvailableDates()
    {
        $todayMaxTime = Carbon::now()->setTimeFromTimeString('18:00:00');

        $this->availableDates= [
            [ 'date' => Carbon::now()->addWeekdays(2),'times' => [] ],
            [ 'date' => Carbon::now()->addWeekdays(3),'times' => [] ],
        ];

        // caso seja depois das 18h, pula o próximo dia útil para evitar agendamentos de última hora
        if(Carbon::now()->gt($todayMaxTime)){
            array_push($this->availableDates,[
                'date'=> Carbon::now()->addWeekdays(4),
                'times' => []
            ]);
        } else{
            array_unshift($this->availableDates,[
                'date'=> Carbon::now()->addWeekdays(1),
                'times' => []
            ]);
        }

        //horários
        foreach ($this->availableDates as $key => $item) {
            $initialTimeOther = $item['date']->setTimeFromTimeString('07:30:00')->toImmutable();
            $finalTimeOther = $item['date']->setTimeFromTimeString('17:30:00')->toImmutable();

            while($initialTimeOther->lt($finalTimeOther)){
                $initialTimeOther = $initialTimeOther->addHours(1);

                // Prevenindo o cadastro de mais de 3 agendamentos em um mesmo horário
                $getAppointments = Appointment::where('datetime', $initialTimeOther)->get();
                if(count($getAppointments) < 3){
                    array_push($this->availableDates[$key]['times'],$initialTimeOther);
                }
            }
        }
    }

    public function hydrate()
    {
        $this->getAvailableDates();
    }
}

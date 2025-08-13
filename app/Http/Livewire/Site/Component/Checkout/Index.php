<?php

namespace App\Http\Livewire\Site\Component\Checkout;

use App\Mail\Lead;
use App\Models\Appointment;
use App\Models\Client;
use Cow\AdminSetup\Models\Config;
use Cow\AdminSetup\Models\FormLog;
use Livewire\Component;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class Index extends Component
{
    public $step, $type, $form, $card, $client, $appointment, $currentPlan, $showButton = false;

    protected $listeners = ['dispatchPageDataLayer'];

    /**
    * Lista de steps:
    * 1 = Cadastro
    * 1.1 = Verificação de número
    * 2 = Escolha de planos
    * 3 = Checkout
    * 4 = Agendamento (site.component.appointment.index)
    */

    protected $messages = [

        'form.token.min' => 'Por favor, informe um código válido.',
        'form.phone.min' => 'Por favor, informe um telefone válido.',
        'form.problem.required' => 'Por favor, selecione uma opção.',
        'form.contact_via.required' => 'Por favor, selecione uma opção.',

        'form.*.captcha' => 'Captcha inválido, tente novamente.',
        'form.*.required' => 'Esse campo é obrigatório.',
        'form.*.max' => 'Máximo de :max caracteres.',
        'form.*.email' => 'O e-mail informado não é válido.',

        'card.exp_month.max' => 'Por favor, informe um mês válido.',
        'card.exp_year.min' => 'Por favor, informe um ano válido.',
        'card.cvv.digits' => 'Por favor, informe um CVV válido.',

        'card.*.required' => 'Esse campo é obrigatório.',
        'card.*.size' => 'Esse campo precisa ter :size caracteres.',
        'card.*.cnpj' => 'Por favor, informe um CNPJ válido.',
        'card.*.cpf' => 'Por favor, informe um CPF válido.',
        'card.*.max' => 'Máximo de :max caracteres.',
        'card.*.min' => 'Mínimo de :min caracteres.',
    ];

    public function mount()
    {
        $this->step = 1;
        $this->showButton = false;
        $this->card['document_type'] = 'CPF';
    }

    public function render()
    {
        return view('livewire.site.component.checkout.index');
    }

    /**
    * Etapa 1 do formulário: Cadastro/Atualização de dados
    *
    */
    public function submitStepOneRegister()
    {
        // $data = $this->form;

        $this->validate([
            'form.name' => 'required|max:150',
            'form.email' => 'required|max:45|email',
            'form.phone' => 'required|max:30|min:16',
            'form.problem' => $this->type == 'Help Es' ? 'required' : 'nullable',
            'form.role' => $this->type == 'Treinamento' ? 'required' : 'nullable',
            'form.contact_via' => 'required',
            'form.message' => 'nullable|max:700',
            'form.captcha' => 'required|captcha',
        ]);

        if ($this->type == 'Help Es') {
            if(is_array($this->form['problem'])){
                $this->form['problem'] = implode(', ', $this->form['problem']);
            }
        }

        $this->form['interest'] = $this->type;

        $data = $this->form;

        //--------------------------------------------
        //--------------------------------------------
        //CRIANDO OU ATUALIZANDO O CLIENTE
        $client = Client::whereEmail($data['email'])->first();

        if ($client) {
            $client->update($data);
        }else {
            $client = Client::create($data);
        }

        $this->client = $client;


        //--------------------------------------------
        //--------------------------------------------
        //DATALAYER: PASSO 1
        $this->dispatchDataLayer('checkout_1_cadastro', $data);

        //--------------------------------------------
        //--------------------------------------------
        //VERIFICAÇÃO VIA TOKEN

        // Se o cliente já tiver verificado o número, pula para a escolha de planos
        if(!is_null($this->client->verified_at)){
            //--------------------------------------------
            //PAGE DATALAYER: PASSO 2
            $this->dispatchPageDataLayer('checkout_treinamentos_planos', 'checkout_helpes_planos');
            //--------------------------------------------
            //MAIL: Enviando Lead
            $this->sendLeadMail($this->form);
            $this->step = 2;
            return;
        }

        // Token de verificação
        $body = [
            "key" => env('SMS_TOKEN_KEY'),
            "number"=>"55" . preg_replace("/[^a-zA-Z0-9]/", '', $this->client->phone),
            "template" => "<#> Excel Solutions: Seu código de verificação é: {999-999}",
            "expire" => 200
        ];

        $sendToken = json_decode(
            Http::withBody(json_encode($body), 'application/json')->post('https://api.smstoken.com.br/token/v1/verify')
        );

        if($sendToken->situacao == "OK"){
            $this->step = 1.1;
            $this->dispatchBrowserEvent('start-countdown');

            //--------------------------------------------
            //PAGE DATALAYER: PASSO 1.1 VERIFICAÇÃO
            $this->dispatchPageDataLayer('checkout_treinamentos_cadastro_2', 'checkout_helpes_cadastro_2');
        }

        else{
            $this->dispatchBrowserEvent('token-error', [
                'title' => 'Erro na validação do token via SMS',
                'message' => 'Houve um erro na validação do token via SMS, tente novamente mais tarde.'
            ]);
            Log::channel('smstoken')->error(json_encode($sendToken));
            return;
        }
    }

    /**
    * Etapa 1.1 do formulário: Código de verifição (SMS)
    *
    */
    public function submitStepOneVerify()
    {
        $this->validate([
            'form.token' => 'required|string|min:7',
        ]);

        $token = preg_replace('/[^a-zA-Z0-9]/', '', $this->form['token']);

        $body = [
            "key" => env('SMS_TOKEN_KEY'),
            "number"=>"55" . preg_replace("/[^a-zA-Z0-9]/", '', $this->client->phone),
            "code" => $token,
        ];

        $verifyToken = json_decode(
            Http::withBody(json_encode($body), 'application/json')->post('https://api.smstoken.com.br/token/v1/check')
        );

        if($verifyToken->situacao == "OK" && $verifyToken->checked){
            $this->client->update([
                'verified_token' => true,
                'verified_at' => Carbon::now(),
            ]);

            //--------------------------------------------
            //MAIL: Enviando Lead
            $this->sendLeadMail($this->form);

            //--------------------------------------------
            //PAGE DATALAYER: PASSO 2
            $this->dispatchPageDataLayer('checkout_treinamentos_planos', 'checkout_helpes_planos');

            //--------------------------------------------
            //DATALAYER: PASSO 1.1
            $this->dispatchDataLayer('checkout_1_verificacao', array_merge($this->form, [
                'verified_token' => $this->client->verified_token,
                'verified_at' => $this->client->verified_at,
            ]));

            $this->step = 2;
        }

        else{
            $this->dispatchBrowserEvent('token-error', [
                'title' => 'Erro ao validar o token',
                'message' => 'Houve um erro ao validar o token de verificação, ele pode estar incorreto ou ter expirado. Reenvie o código e tente novamente.'
            ]);
            if(!isset($verifyToken->checked)){
                Log::channel('smstoken')->error(json_encode($verifyToken));
            }
            return;
        }
    }

    /**
    * Etapa 2 do formulário (Help Es e Treinamentos): Escolha dos planos
    *
    */
    public function submitStepTwo($product, $duration, $value)
    {
        $this->currentPlan = [
            'product' => $product,
            'duration' => $duration,
            'value' => $value
        ];

        //--------------------------------------------
        //--------------------------------------------
        //DATALAYER: PASSO 2
        $this->dispatchDataLayer('checkout_2_planos', array_merge($this->form, $this->currentPlan));
        $this->step = 3;

        //--------------------------------------------
        //PAGE DATALAYER: PASSO 3
        $this->dispatchPageDataLayer('checkout_treinamentos_start', 'checkout_helpes_start');

        return;
    }

    /**
    * Etapa 3 do formulário (Treinamento e HelpEs): Checkout Transparente
    *
    */
    public function submitStepThree()
    {
        // dd($this->currentPlan['value']);
        $this->validate([
            'card.number' => 'string|required|size:19',
            'card.label' => 'string|required',
            'card.holder_name' => 'string|required|max:255|min:3',
            'card.exp_month' => 'numeric|required|digits:2|max:12',
            'card.exp_year' => 'numeric|required|digits:2|min:'.now()->format('y'),
            'card.cvv' => 'numeric|required|digits:3',
            'card.document_type' => 'string|required',
            'card.document' => $this->card['document_type'] == 'CPF' ? 'string|required|size:14|cpf' : 'string|required|size:18|cnpj',
            'card.zip_code' => 'string|required|size:9',
            'card.adress' => 'string|required|max:100|min:3',
            'card.adress_number' => 'string|required|max:55|min:1',
            'card.neighborhood' => 'string|required|max:100|min:3',
            'card.complement' => 'nullable|max:128',
            'card.city' => 'string|required|max:64|min:3',
            'card.state' => 'string|required',
        ]);


        //--------------------------------------------
        //--------------------------------------------
        //CRIANDO TOKEN DO CARTÃO
        $card = [
            "type" => "card",
            "card" => [
                "number"  => preg_replace("/[^a-zA-Z0-9]/", '', $this->card['number']),
                "holder_name"  => $this->card['holder_name'],
                "exp_month"  => $this->card['exp_month'],
                "exp_year"  => $this->card['exp_year'],
                "cvv"  => $this->card['cvv'],
                "label"  => $this->card['label']
            ]
        ];

        $createCardToken = Http::withQueryParameters([
            'appId' => env('PAGARME_PUBLIC_KEY'),
        ])
        ->withBody(json_encode($card), 'application/json')
        ->post('https://api.pagar.me/core/v5/tokens');

        if ($createCardToken->failed()) {
            $this->dispatchBrowserEvent('payment-error-card');
            Log::channel('pagarme')->error(json_encode($createCardToken->object()));
            return;
        }

        if ($createCardToken->successful()) {

            $cardToken = $createCardToken->object();
            $clientPhoneNumber = Str::of(preg_replace("/[^a-zA-Z0-9]/", '', $this->client->phone))->substr(2)->value;
            $clientPhoneAreaCode = Str::before(preg_replace("/[^a-zA-Z0-9]/", '', $this->client->phone), $clientPhoneNumber);


            //--------------------------------------------
            //--------------------------------------------
            // TREINAMENTO: CRIANDO O PEDIDO DE ASSINATURA
            if ($this->type == 'Treinamento') {

                $body = [
                    'plan_id' => env('PAGARME_PLAN_ID'),
                    'payment_method' => 'credit_card',
                    'installments' => 1,
                    'customer' => [
                        'name' => $this->client->name,
                        'email' => $this->client->email,
                        'document' => preg_replace("/[^a-zA-Z0-9]/", '', $this->card['document']),
                        'document_type' => $this->card['document_type'],
                        'type' => ($this->card['document_type'] == 'CPF' ? 'individual' : 'company'),
                        'phones' => [
                            'mobile_phone' => [
                                'country_code' => '55',
                                'area_code' => $clientPhoneAreaCode,
                                'number' => $clientPhoneNumber
                            ]
                        ],
                    ],
                    'card_token' => $cardToken->id,
                    'card' => [
                        'billing_address' => [
                            'line_1' => $this->card['adress_number'] . ', ' . $this->card['adress'] . ', ' . $this->card['neighborhood'],
                            'line_2' => $this->card['complement'] ?? null,
                            'zip_code' => preg_replace("/[^a-zA-Z0-9]/", '', $this->card['zip_code']),
                            'city' => $this->card['city'],
                            'state' => $this->card['state'],
                            'country' => 'BR'
                        ],
                    ],
                ];

                $subscription = Http::withBasicAuth(env('PAGARME_KEY'), '')
                ->withBody(json_encode($body), 'application/json')
                ->post('https://api.pagar.me/core/v5/subscriptions');

                if ($subscription->failed()) {
                    $this->dispatchBrowserEvent('payment-error');
                    Log::channel('pagarme')->error(json_encode($subscription->object()));
                    return;
                }

                if ($subscription->successful()) {
                    $subscriptionData = $subscription->object();

                    if($subscriptionData->status == 'active'){
                        $this->appointment = Appointment::create([
                            'title' => 'Interesse em Curso',
                            'message' => $this->form['message'] ?? null,
                            'type' => $this->type,
                            'product' => $this->currentPlan['product'],
                            'product_value' => $this->currentPlan['value'],
                            'duration' => $this->currentPlan['duration'],
                            'client_id' => $this->client->id,
                            'payment_order_id' => $subscriptionData->id,
                            'payment_code' => $subscriptionData->code,
                            'payment_amount' => $subscriptionData->minimum_price ?? null,
                            'payment_status' => $subscriptionData->status,
                            'payment_url' => route('site.appointments.index', ['order_id' => $subscriptionData->id])
                        ]);

                        return redirect()->route('site.appointments.index', ['order_id' => $subscriptionData->id]);
                    }
                    else{
                        $this->dispatchBrowserEvent('payment-error-card');
                        Log::channel('pagarme')->error(json_encode($subscription->object()));
                    }
                }
            }

            //--------------------------------------------
            //--------------------------------------------
            // HELPES: CRIANDO O PEDIDO DE COMPRA
            else{
                $body = [
                    'closed' => 'true',
                    'customer' => [
                        'name' => $this->client->name,
                        'email' => $this->client->email,
                        'document' => preg_replace("/[^a-zA-Z0-9]/", '', $this->card['document']),
                        'document_type' => $this->card['document_type'],
                        'type' => ($this->card['document_type'] == 'CPF' ? 'individual' : 'company'),
                        'phones' => [
                            'mobile_phone' => [
                                'country_code' => '55',
                                'area_code' => $clientPhoneAreaCode,
                                'number' => $clientPhoneNumber
                            ]
                        ],
                    ],
                    'items' => [
                        [
                            'quantity' => 1,
                            'id' => 0,
                            'description' => $this->currentPlan['product'],
                            'amount' => $this->currentPlan['value'] * 100,
                            'code' => 0
                        ]
                    ],
                    'payments' => [
                        [
                            'payment_method' => 'credit_card',
                            'amount' => $this->currentPlan['value'] * 100,
                            'credit_card' => [
                                'installments' => 1,
                                'statement_descriptor' => 'EXCELSLTION',
                                'card_token' => $cardToken->id,
                                'card' => [
                                    'billing_address' => [
                                        'line_1' => $this->card['adress_number'] . ', ' . $this->card['adress'] . ', ' . $this->card['neighborhood'],
                                        'line_2' => $this->card['complement'] ?? null,
                                        'zip_code' => preg_replace("/[^a-zA-Z0-9]/", '', $this->card['zip_code']),
                                        'city' => $this->card['city'],
                                        'state' => $this->card['state'],
                                        'country' => 'BR'
                                    ],
                                ],
                            ],
                        ],
                    ],
                ];

                $order = Http::withBasicAuth(env('PAGARME_KEY'), '')
                ->withBody(json_encode($body), 'application/json')
                ->post('https://api.pagar.me/core/v5/orders');

                if ($order->failed()) {
                    $this->dispatchBrowserEvent('payment-error');
                    Log::channel('pagarme')->error(json_encode($order->object()));
                    return;
                }

                if ($order->successful()) {
                    $orderData = $order->object();

                    if($orderData->status == 'paid'){
                        $this->appointment = Appointment::create([
                            'title' => $this->form['problem'],
                            'message' => $this->form['message'] ?? null,
                            'type' => $this->type,
                            'product' => $this->currentPlan['product'],
                            'product_value' => $this->currentPlan['value'],
                            'duration' => $this->currentPlan['duration'],
                            'client_id' => $this->client->id,
                            'payment_order_id' => $orderData->id,
                            'payment_code' => $orderData->code,
                            'payment_amount' => $orderData->minimum_price ?? null,
                            'payment_status' => $orderData->status,
                            'payment_url' => route('site.appointments.index', ['order_id' => $orderData->id])
                        ]);

                        return redirect()->route('site.appointments.index', ['order_id' => $orderData->id]);
                    }
                    else{
                        $this->dispatchBrowserEvent('payment-error-card');
                        Log::channel('pagarme')->error(json_encode($order->object()));
                    }
                }
            }

        }
    }

    /**
    * Atualizar telefone
    *
    */
    public function changeClientPhone()
    {
        $this->validate([
            'form.phone' => 'required|max:30|min:14',
        ]);

        $client = $this->client;

        if ($client) {
            $client->update([
                'phone' => $this->form['phone'],
            ]);
        }

        $this->dispatchBrowserEvent('form-updated-phone');
        $this->resetValidation();
        $this->resetToken();
    }

    /**
    * Reenviar token para confirmar número de telefone
    *
    */
    public function resetToken()
    {
        // Token de verificação
        $body = [
            "key" => env('SMS_TOKEN_KEY'),
            "number"=>"55" . preg_replace("/[^a-zA-Z0-9]/", '', $this->client->phone),
            "template" => "<#> Excel Solutions: Seu código de verificação é: {999-999}",
            "expire" => 200
        ];

        $sendToken = json_decode(
            Http::withBody(json_encode($body), 'application/json')->post('https://api.smstoken.com.br/token/v1/verify')
        );

        if($sendToken->situacao == "OK"){
            $this->step = 1.1;
            $this->dispatchBrowserEvent('start-countdown');
            $this->showButton = false;
        }
        else{
            $this->dispatchBrowserEvent('token-error', [
                'title' => 'Erro na validação do token via SMS',
                'message' => 'Houve um erro na validação do token via SMS, tente novamente mais tarde.'
            ]);
            Log::channel('smstoken')->error(json_encode($sendToken));
            return;
        }
    }

    /**
    * Buscar CEP
    *
    */
    public function updatedCardZipCode($val)
    {
        $zipcode = preg_replace('/[^a-zA-Z0-9]/', '', $val);

        if (strlen($zipcode) == 8) {
            $getAdress = Http::get('https://viacep.com.br/ws/'.$zipcode.'/json/')->object();

            if(isset($getAdress->erro)){
                $this->addError('card.zip_code', 'Por favor, informe um CEP válido.');
            } else{
                $this->card['adress'] = $getAdress->logradouro;
                $this->card['neighborhood'] = $getAdress->bairro;
                $this->card['city'] = $getAdress->localidade;
                $this->card['state'] = $getAdress->uf;
                $this->resetErrorBag('card.zip_code');
            }
        }
    }

    /**
    * Disparar dataLayer entre os passos do checkout
    *
    */
    public function dispatchDataLayer(string $identifier, array $data)
    {
        $dataLayer = [
            'event' => 'form_submit',
            'identificador' => $identifier,
        ];

        if(isset($data['captcha'])){
            unset($data['captcha']);
        }

        if(isset($data['token'])){
            unset($data['token']);
        }

        $this->dispatchBrowserEvent('dataLayer', ['dataLayer' => array_merge($dataLayer, $data)]);
    }

    /**
    * Disparar dataLayer simples ao iniciar as etapas
    *
    */
    public function dispatchPageDataLayer(string $event_training, string $event_helpes)
    {

        if($this->type == 'Treinamento'){
            $dataLayer = [
                'event' => $event_training,
            ];
        }
        else{
            $dataLayer = [
                'event' => $event_helpes,
            ];
        }

        $this->dispatchBrowserEvent('dataLayer', ['dataLayer' => $dataLayer]);
    }

    /**
    * Disparar e-mail no cadastro de lead/cliente
    *
    */
    public function sendLeadMail($form)
    {
        if (setting('mail.received.address.lead') && setting('mail.received_cc.address.lead')) {
            $to = setting('mail.received.address.lead');
            $cc = explode(',', setting('mail.received_cc.address.lead'));

            $mail = Mail::to($to);

            if (is_array($cc) && count(array_filter($cc)) > 0 && !in_array($to, $cc)) $mail->cc($cc);

            $mail->send(new Lead($this->type, $form));
        }
        else{
            $form['errors'] = "Não foi possível enviar o e-mail. Verifique as configurações para 'mail.received.address.lead' e 'mail.received_cc.address.lead'.";

            $data = [
                'event' => 'form_submit',
                'identificador' => 'form_lead',
                'type' => 'form_lead',
            ];

            $log = array_merge($data, ['json' => json_encode(array_merge($data, $form))]);

            FormLog::create($log);
        }
    }

    public function boot()
    {
        $this->dispatchBrowserEvent('refresh-masks');
    }
}

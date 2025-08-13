<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\HelpE;
use Illuminate\Http\Request;

class HelpEsController extends Controller
{
    public function index(Request $request)
    {

        $testimonies = collect([
            [
                'name' => 'Henrique Leite',
                'role' => 'HealthCO Consultoria em Saúde',
                'description' => '"Gostaria de expressar minha imensa satisfação com a Excel Solutions pelo trabalhado excepcional realizado no desenvolvimento de um sistema totalmente baseado em VBA. Desde o início, a equipe da Excel Solutions demonstrou profissionalismo e habilidade técnica, resultando em um produto que não apenas atendeu, mas superou nossas expectativas. A comunicação eficiente e a dedicação em compreender nossas necessidades foram cruciais, tornando a Excel Solutions a escolha perfeita para desenvolver a nossa necessidade."',
            ],
            [
                'name' => 'Priscila Morales',
                'role' => 'Morales Tapetes',
                'description' => '"O serviço foi realizado impecavelmente no prazo combinado, além dos Especialistas sempre atenciosos e responderem pronta a qualquer duvida. Nossa empresa entrou em outro patamar de gestão com o serviço realizado. Indicaria sem dúvida a qualquer empresário que queria um Consultoria Especializada"',
            ],
        ]);

        $faqs = collect([
            [
                'title' => ' Como agendar um <i>Help</i><strong>ES</strong>?',
                'description' => '<p>É rápido e fácil! Clique em um dos botões <strong>PRECISO DE UM <i>Help</i>ES</strong> que estão por aqui para avançar ao cadastro, informe seus dados e qual o problema com suas planilhas de Excel. </p>
                <p>PRONTO! Indicaremos o tempo mais adequado para você, com a ajuda de um Especialista Excel Solutions, encontrarem um uma solução para o seu problema. </p>
                <p>Daí é só seguir com a contratação do serviço e agendar online a consulta em tempo real com o Especialista no melhor horário para você.</p>',

            ],
            [
                'title' => 'Posso resolver mais de um problema?',
                'description' => '<p>SIM! Vai depender da complexidade de cada problema e do tempo que você contratou para resolvê-los. Você também poderá contratar mais tempo com o Especialista, quando precisar, é só seguir os mesmos passos que deu da primeira vez para Contratar o <i>Help</i><strong>ES</strong>.</p>',
            ],
            [
                'title' => 'Tenho dados sigilosos, como prosseguir?',
                'description' => '<p>Você deverá informar sobre a necessidade de uma <i>NDA (Non Disclosure Agreement)</i> na etapa de cadastro, um contrato entre ambas as partes, para não divulgação de informações, e seguir com a contratação do serviço e agendamento da Consulta. </p>
                <p>Antes, porém, uma Gestora de Sucesso irá entrar em contato contigo para colher os dados da empresa e confeccionar a NDA, que deverá ser assinada pelo responsável antes da Consulta agendada com o Especialista Excel Solutions.</p>',
            ],
            [
                'title' => 'Terei garantia da resolução do problema?',
                'description' => '<p>SIM. O Especialista Excel Solutions ir estudar o problema junto com você e encontrar a melhor solução no tempo contrato.</p>
                <p>Caso esse tempo não seja suficiente devido à complexidade do problema ou você esteja buscando uma solução mais robusta, então o Especialista vai indicar o tempo necessário para desenvolvimento ou a contratação da ES Consultoria, dedicada a desenvolvimento de soluções em análise de dados para Empresas.</p>',
            ],
        ]);

        return view('site.help_es.index', compact('testimonies','faqs'));
    }
}

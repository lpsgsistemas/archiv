<?php

namespace App\Http\Controllers\Site;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TrainingsController extends Controller
{
    public function index(Request $request)
    {
        $testimonies = collect([
            [
                'name' => 'Luana Ratier',
                'role' => 'Financeiro/Faturamento Alubauen',
                'description' => '<p>"Fiz o treinamento Profissional de Excel pela empresa e foi maravilhoso o ensinamento! Ajudou na minha rotina diária, pois, trabalhar com muitas planilhas é necessário um conhecimento adequado, e, com os cursos, comecei a ter um domínio muito maior! Hoje já está introduzido até na minha vida particular!</p>
                <p>Sou grata pelos ensinamentos e que a ES continue assim, levando o aprendizado de primeira qualidade pra empresas e pessoas, pois faz toda a diferença! Falo por experiência própria!"</p>',
            ],
            [
                'name' => 'Rosana Ribas Kovalski',
                'role' => 'Pedagoga na Prefeitura de Curitiba',
                'description' => '<p>“Os cursos de Excel que fiz na Excel Solutions transformaram minha vida profissional ao simplificar tarefas complexas, permitindo análises precisas e agilizando processos de tomada de decisão."</p>',
            ],
            [
                'name' => 'Fábio Fagundes',
                'role' => 'Área Comercial do Grupo Zonta - Condor',
                'description' => '<p>“Ter feito os cursos da Excel Solutions foi um divisor em minha vida pessoal e profissional, além da qualidade dos Instrutores, a segurança que me transmitira para estar em frente as planilhas mudou meu dia a dia. Hoje faço além daquilo que me pedem, de forma clara e objetiva.”</p>',
            ],
            [
                'name' => 'Gleidson Teixeira',
                'role' => 'WHB Automotive',
                'description' => '<p>"Os cursos da Excel Solutions foram fundamentais para alavancar minha carreira profissional. Aprendi habilidades essenciais que me destacaram no mercado de trabalho e me deram confiança para enfrentar desafios complexos. Sou imensamente grato pela oportunidade de crescer e evoluir com o conhecimento adquirido."</p>',
            ],
        ]);

        $faqs = collect([
            [
                'title' => ' Qual o formato das aulas?',
                'description' => '<p>Todas Ao Vivo Online, práticas e interativas. As turmas regulares têm aulas Segundas e Quartas-feiras das 19h às 20h:40 e aos Sábados das 08h:20 às 10h e das 10h:20 às 12h.</p>
                <p>Na primeira aula você será orientado por um de nossos instrutores sobre a didática dos cursos que compõe o treinamento e a metodologia empregada em cada um deles para desenvolver em nossos alunos habilidade que vão além das aplicadas no uso do Excel.</p>
                ',
            ],
            [
                'title' => 'O que vou aprender?',
                'description' => '<p>O Treinamento Profissional de Excel é composto por 03 cursos de aprendizado evolutivo:</p>
                <ol class="">
                    <li>Excel Fundamental;</li>
                    <li>Excel Essencial;</li>
                    <li>Excel Avançado,</li>
                </ol>
                <p>Cada um com 08 aulas de conteúdo teórico, muita prática com exercícios em sala de aula, feitos juntos e com o apoio do instrutor, projetos extraclasse que irão ajudar a reforçar o conhecimento e ao final de cada nível 01 aula para avaliação, totalizando 45 horas de treinamento.</p>',
            ],
            [
                'title' => 'Posso tirar dúvidas durante a aula?',
                'description' => '<p>SIM! Esse é um dos diferenciais dos treinamentos Excel Solutions, a interação direta do aluno com o seu instrutor, seja na aula Ao Vivo Online ou pela Plataforma Educacional via Chat. </p>
                <p>Nas aulas você deve esclarecer eventuais dúvidas na execução dos exercícios práticos, para que não tenha dificuldades na execução dos projetos extraclasse. E se mesmo assim alguma dúvida surgir, ainda pode contar com a ajuda do seu instrutor pelo Chat da Plataforma Educacional.</p>',
            ],
            [
                'title' => 'O treinamento tem certificado?',
                'description' => '<p>SIM! Cada um dos 03 cursos que compõem o treinamento tem no final uma aula de avalição. Por isso, a cada nível concluído com êxito você receberá um certificado de Aprovação no Nível, e ao final do Treinamento a Certificação, reconhecida pelo mercado de trabalho, de um Profissional Excel Solutions.</p>',
            ],
        ]);

        return view('site.trainings.index', compact('testimonies', 'faqs'));
    }

}

<?php

return [
    /**
     * extensão de arquivos para upload
     */
    'ext' => env('SETUP_UPLOAD_EXT', 'webp'),

    /**
     * Qualidade da nova imagem 80%, assim conseguimos comprimir e manter a qualidade
     */
    'quality' => env('SETUP_UPLOAD_QUALITY', 80),

    /**
     * Disco padrão onde vamos guardar as imagens public, local ou s3
     */
    'disk' => env('SETUP_UPLOAD_DISK', env('FILESYSTEM_DRIVER')),

    /***
     * Gerador de sitemap
     * aqui consegumos configurar as urls que não quermos que apareça e adicionar models para gerar rotas dinamica
     * Mas fique atento não é complicado mas não vai funcionar para tudo, precisa ter um slug e um campo data para usar como agrupador na hora de mostrar no sitemap_index.xml
     * para excluir uma rota é só incluir um novo indice no array igual exemplo abaixo para servicos.
     */
    'sitemap' => [
        'status' => env('SETUP_UPLOAD_SITEMAP', true),
        'excepts' => [
            'site.appointments.index'
        ],
        'models' => [],
    ],

    /**
     * Gerador de robots.txt vc pode configurar rotas que não quer e as que vc quer mostrar.
     */
    'robots' => [
        'user-agent' => '*',
        'disallow' => [
            '/admin',
            '/login',
            '/logout',
            '/password/email',
            '/password/reset',
            '/register',
        ],
        'allow' => [],
    ],

    /**
     * Api de integração com api.openai.com
     */
    'openai_api_key' => env('OPENAI_API_KEY', null),
    'rdstation_api_key' => env('RD_TOKEN', null),
];

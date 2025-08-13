<?php

namespace Database\Seeders;

use Cow\AdminSetup\Models\Setting;
use Illuminate\Database\Seeder;
use Cow\AdminSetup\Services\Acl;
use Illuminate\Support\Str;

/**
 * Para criar um group de permissão, permissão e menu!
 *
 * Fique atento!!!
 *
 * $this->acl->findParentMenu(null) // Para recuperar o menu pai vc precisa passar o slug.
 * $this->acl->findGroup('configuracao') // Para associar um grupo a uma permissão vc precisa passar o slug do grupo.
 * $this->acl->findPermission('admin_setup.config.edit') // Para associar uma permissão a um novo menu vc precisa passar o slug da permissão.
 *
 *
 * Para criar um novo menu vc precisa seguir a estrura ex:
 * $this->acl->createOrUpdateMenu([
 *     'name' => 'Configuração',
 *     'slug' => Str::slug('Configuração'),
 *     'description' => 'Configuração',
 *     'icon' => 'fas fa-cogs nav-icon',
 *     'menu_id' => $this->acl->findParentMenu(null),
 *     'alert' => null,
 *     'permission_id' => $this->acl->findPermission('admin_setup.config.edit'),
 * ]);
 *
 * Para criar um novo grupo de permissão vc precisa seguir a estrutura ex:
 * $this->acl->createOrUpdateGroup([
 *   'name' => 'Configuração',
 *   'slug' => 'configuracao',
 * ]);
 *
 *
 * Para criar uma nova permissão vc precisa seguir a estrutura ex:
 * $this->acl->createOrUpdatePermission([
 *  'description' => 'Permite visualizar tela de configurações',
 *  'slug' => 'admin_setup.settings.test',
 *  'permission_group_id' => $this->acl->findGroup('configuracao'),
 *  'param' => null
 *]);
 *
 *
 */
class AclSeeder extends Seeder
{
    private $acl, $settings;

    public function __construct()
    {
        $this->acl = new Acl;
        $this->settings = new Setting();
    }
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /**
         * Não alterar aqui procure o método abaixo
         */

        $this->group();
        $this->permission();
        $this->menu();
        $this->settings();
    }

    private function group()
    {
        /**Duplicar as a função conforme sua necessidade */
        $this->acl->createOrUpdateGroup([
            'name' => 'Agendamentos',
            'slug' => 'agendamentos',
        ]);
        $this->acl->createOrUpdateGroup([
            'name' => 'Clientes',
            'slug' => 'clientes',
        ]);
    }

    private function permission()
    {
        //agendamentos
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite visualizar a lista de agendamentos',
            'slug' => 'admin.appointments.index',
            'permission_group_id' => $this->acl->findGroup('agendamentos'),
            'param' => null
        ]);
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite editar cadastro de agendamento',
            'slug' => 'admin.appointments.edit',
            'permission_group_id' => $this->acl->findGroup('agendamentos'),
            'param' => null
        ]);
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite excluir cadastro de agendamento',
            'slug' => 'admin.appointments.destroy',
            'permission_group_id' => $this->acl->findGroup('agendamentos'),
            'param' => null
        ]);

        // clientes
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite visualizar a lista de clientes',
            'slug' => 'admin.clients.index',
            'permission_group_id' => $this->acl->findGroup('clientes'),
            'param' => null
        ]);
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite criar novo cliente',
            'slug' => 'admin.clients.create',
            'permission_group_id' => $this->acl->findGroup('clientes'),
            'param' => null
        ]);
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite editar cadastro de cliente',
            'slug' => 'admin.clients.edit',
            'permission_group_id' => $this->acl->findGroup('clientes'),
            'param' => null
        ]);
        $this->acl->createOrUpdatePermission([
            'description' => 'Permite excluir cadastro de cliente',
            'slug' => 'admin.clients.destroy',
            'permission_group_id' => $this->acl->findGroup('clientes'),
            'param' => null
        ]);
    }

    private function menu()
    {
        /**Duplicar as a função conforme sua necessidade */
        // $this->acl->createOrUpdateMenu([
        //     'name' => 'Configuração',
        //     'slug' => Str::slug('Configuração'),
        //     'description' => 'Configuração',
        //     'icon' => 'fas fa-cogs nav-icon',
        //     'menu_id' => $this->acl->findParentMenu(null),
        //     'alert' => null,
        //     'permission_id' => $this->acl->findPermission('admin_setup.config.edit'),
        // ]);
        $this->acl->createOrUpdateMenu([
            'name' => 'Agendamentos',
            'slug' => Str::slug('Agendamentos'),
            'description' => 'Agendamentos',
            'icon' => 'far fa-calendar-alt nav-icon',
            'menu_id' => $this->acl->findParentMenu(null),
            'alert' => null,
            'permission_id' => $this->acl->findPermission('admin.appointments.index'),
        ]);
        $this->acl->createOrUpdateMenu([
            'name' => 'Clientes',
            'slug' => Str::slug('Clientes'),
            'description' => 'Clientes',
            'icon' => 'fas fa-users nav-icon',
            'menu_id' => $this->acl->findParentMenu(null),
            'alert' => null,
            'permission_id' => $this->acl->findPermission('admin.clients.index'),
        ]);
    }

    private function settings()
    {
        /**Duplicar as a função conforme sua necessidade */
        $mailLead = $this->settings->firstOrNew(['key' => 'mail.received.address.lead']);
        if (!$mailLead->exists) {
            $mailLead->fill([
                'display_name' => 'E-mail que recebe os novos cadastros de lead',
                'value'        => 'rafaela.is@thenewblack.me',
                'details'      => '',
                'type'         => 'text',
                'order'        => 11,
                'group'        => 'Smtp',
            ])->save();
        }

        $ccLead = $this->settings->firstOrNew(['key' => 'mail.received_cc.address.lead']);
        if (!$ccLead->exists) {
            $ccLead->fill([
                'display_name' => 'E-mails que recebem os novos cadastros de lead em cópia',
                'value'        => null,
                'details'      => '',
                'type'         => 'text',
                'order'        => 12,
                'group'        => 'Smtp',
            ])->save();
        }

        $ccAppointment = $this->settings->firstOrNew(['key' => 'mail.received_cc.address.appointment']);
        if (!$ccAppointment->exists) {
            $ccAppointment->fill([
                'display_name' => 'E-mails que recebem as confirmações de agendamento em cópia',
                'value'        => null,
                'details'      => '',
                'type'         => 'text',
                'order'        => 13,
                'group'        => 'Smtp',
            ])->save();
        }

        $mailAppointment = $this->settings->firstOrNew(['key' => 'mail.received.address.appointment']);
        if (!$mailAppointment->exists) {
            $mailAppointment->fill([
                'display_name' => 'E-mail que recebe as confirmações de agendamento',
                'value'        => 'rafaela.is@thenewblack.me',
                'details'      => '',
                'type'         => 'text',
                'order'        => 13,
                'group'        => 'Smtp',
            ])->save();
        }
    }
}

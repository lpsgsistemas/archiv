<?php
/*
*            (__)
*            (oo)
*     /-------\/
*    / |     ||
*   *  ||----||
*      ^^    ^^
*     Vaca Esperta
*/

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Cow\AdminSetup\Services\Acl;
use Illuminate\Support\Facades\Hash;

/**
 *
 */
class AclAccessUserSeeder extends Seeder
{
    private $acl;

    public function __construct()
    {
        $this->acl = new Acl;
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

        $this->profiles();
        $this->users();
        $this->permissions();
    }

    private function profiles()
    {
        /**Duplicar as a função conforme sua necessidade */
        $this->acl->createProfile(
            data: [
                'name' => 'TNB',
                'slug' => 'tnb',
            ]
        );

        $this->acl->createProfile(
            data: [
                'name' => 'Administrativo',
                'slug' => 'administrativo',
            ]
        );
    }

    private function users()
    {
        /**Duplicar as a função conforme sua necessidade */
        $this->acl->createUser(
            data: [
                'name' => 'Equipe TNB',
                'email' => 'equipe@tnb.studio',
                'password' => Hash::make('vacaloca2024!@%$'),
                'status' => true,
            ],
            profile: 'tnb'
        );
    }

    private function permissions()
    {
        $excepts = [
            'admin_setup.profiles.index',
            'admin_setup.profiles.create',
            'admin_setup.profiles.edit',
            'admin_setup.profiles.destroy',
            'admin_setup.profiles.permissions',
            'admin_setup.layout.index',
            'admin_setup.companies.index',
            'admin_setup.companies.create',
            'admin_setup.companies.edit',
            'admin_setup.companies.destroy',
        ];
        /**Duplicar as a função conforme sua necessidade */
        /**
         * primeiro argumento é perfil
         * segundo argumento é tudo que vc não quer vincular
         */
        $this->acl->allPermissions(profile: 'tnb', excepts: $excepts);
        $this->acl->allPermissions(profile: 'administrativo', excepts: $excepts);
    }
}

<?php

use App\User;
use Illuminate\Database\Seeder;

class CreateUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Cria o usuário de adminsitrador para o painel do site
        $user = [
            [
                'name' => 'Admin',
                'email' => 'admin@arcasolutions.com.br',
                'password' => bcrypt('admin'),
            ],
        ];

        //Insere o usuário no banco
        foreach ($user as $key => $value) {
            User::create($value);
        }
    }
}

<?php

use App\Company;
use Illuminate\Database\Seeder;

class CreateCompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Some companies must be created following the test guideline
        $companies = [
            [
                //'company_category_id' => 1,
                'title' => 'Pizzaria Mama Mia',
                'phone' => '(14) 99616-8848',
                'adress' => 'R. Aviador Gomes Ribeiro, 12-47',
                'postal' => '17014-000',
                'city' => 'Bauru',
                'state' => 'SP',
                'description' => 'Mama mia pizzaria, tutti bonna gente!',
            ],
            [
                //'company_category_id' => 1,
                'title' => 'Pizzaria Gala',
                'phone' => '(14) 3221-8848',
                'adress' => 'Av. Nossa Senhora de Fátima, 10-24',
                'postal' => '17014-123',
                'city' => 'Bauru',
                'state' => 'SP',
                'description' => 'No description yet',
            ],
            [
                //'company_category_id' => 1,
                'title' => 'Pizzaria Havana',
                'phone' => '(14) 3814-2723',
                'adress' => 'Av. Getúlio Vargas, 11-22',
                'postal' => '17014-114',
                'city' => 'Bauru',
                'state' => 'SP',
                'description' => 'Ao lado da farmácia do Jairo',
            ],
            [
                //'company_category_id' => 1,
                'title' => 'Pizzaria Crispy',
                'phone' => '(14) 3815-1074',
                'adress' => 'Av. Getúlio Vargas, 9-22',
                'postal' => '17012-114',
                'city' => 'Bauru',
                'state' => 'SP',
                'description' => 'Em frente a praça da paz',
            ],
            [
                //'company_category_id' => 1,
                'title' => 'Pizzaria Baggio',
                'phone' => '(14) 3815-0150',
                'adress' => 'R. Major Leonidas Cardoso, 1042',
                'postal' => '18607-700',
                'city' => 'Botucatu',
                'state' => 'SP',
                'description' => 'Descendo a rua do hospital unimed',
            ],
            
        ];

        //Seed the database
        foreach ($companies as $key => $value) {
            Company::create($value);
        }
    }
}

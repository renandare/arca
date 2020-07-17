<?php

use Illuminate\Database\Seeder;

class CreateCategoryCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $companycategories = [
            [
                'category_id' => 1,
                'company_id' => 1,
            ],
            [
                'category_id' => 2,
                'company_id' => 1,
            ],
            [
                'category_id' => 3,
                'company_id' => 1,
            ],
            [
                'category_id' => 4,
                'company_id' => 2,
            ],
            [
                'category_id' => 3,
                'company_id' => 2,
            ],
            [
                'category_id' => 1,
                'company_id' => 3,
            ],
            [
                'category_id' => 2,
                'company_id' => 3,
            ],
            [
                'category_id' => 5,
                'company_id' => 4,
            ],
            [
                'category_id' => 6,
                'company_id' => 4,
            ],
            [
                'category_id' => 4,
                'company_id' => 5,
            ],
            [
                'category_id' => 7,
                'company_id' => 5,
            ],

        ];
          //Seed the database
          \DB::table('category_company')->insert($companycategories);
          
    }
}

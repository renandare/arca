<?php

use App\Category;
use Illuminate\Database\Seeder;

class CreateCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         // Some default categories must be created following the test guideline
         $categories = [
            [
                'name' => 'Auto',
                'enabled' => 1,
            ],
            [
                'name' => 'Beauty and Fitness',
                'enabled' => 1,
            ],
            [
                'name' => 'Entertainment',
                'enabled' => 1,
            ],
            [
                'name' => 'Food and Dining',
                'enabled' => 1,
            ],
            [
                'name' => 'Health',
                'enabled' => 1,
            ],
            [
                'name' => 'Sports',
                'enabled' => 1,
            ],
            [
                'name' => 'Travel',
                'enabled' => 1,
            ],
        ];

        //Seed the database
        foreach ($categories as $key => $value) {
            Category::create($value);
        }
    }
}

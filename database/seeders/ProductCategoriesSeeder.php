<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Vegetables', 'name_si' => 'තැඹරලා', 'name_ta' => 'காய்கறிகள்'],
            ['name' => 'Fruits', 'name_si' => 'පළතුරු', 'name_ta' => 'பழங்கள்'],
            ['name' => 'Grains', 'name_si' => 'ධාන්‍ය', 'name_ta' => 'தானியங்கள்'],
            ['name' => 'Spices', 'name_si' => 'මසාලා', 'name_ta' => 'மசாலாப் பொருட்கள்'],
            ['name' => 'Herbs', 'name_si' => 'ශාක', 'name_ta' => 'மூலிகைகள்'],
            ['name' => 'Tubers', 'name_si' => 'කන්ද්‍ර සහ අල', 'name_ta' => 'கிழங்குகள்'],
        ];

        foreach ($categories as $category) {
            ProductCategory::create($category);
        }
    }
}
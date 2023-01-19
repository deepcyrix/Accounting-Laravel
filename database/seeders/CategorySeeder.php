<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $inflow = Category::create(['name' => 'Inflows', 'slug' => 'inflows']);

        $income = Category::create(['name' => 'Income', 'slug' => 'income', 'parent_id' => $inflow->id ]);
        Category::create(['name' => 'Salary', 'slug' => 'salary', 'parent_id' => $income->id ]);
        Category::create(['name' => 'Wages', 'slug' => 'wages', 'parent_id' => $income->id ]);
        Category::create(['name' => 'Bonuses', 'slug' => 'bonuses', 'parent_id' => $income->id ]);

        $revenue = Category::create(['name' => 'Revenue', 'slug' => 'revenue', 'parent_id' => $inflow->id ]);
        Category::create(['name' => 'Sales', 'slug' => 'sales', 'parent_id' => $revenue->id ]);
        Category::create(['name' => 'Service Fees', 'slug' => 'services-fees', 'parent_id' => $revenue->id ]);
        Category::create(['name' => 'Product Sales', 'slug' => 'product-sales', 'parent_id' => $revenue->id ]);
        Category::create(['name' => 'Affiliate Income', 'slug' => 'affiliate-item', 'parent_id' => $revenue->id ]);

        $outflow = Category::create(['name' => 'Outflows', 'slug' => 'outflows']);
        
        $expenses = Category::create(['name' => 'Expenses', 'slug' => 'expenses', 'parent_id' => $inflow->id ]);
        Category::create(['name' => 'Rent', 'slug' => 'rent', 'parent_id' => $expenses->id ]);
        Category::create(['name' => 'Insurance', 'slug' => 'insurance', 'parent_id' => $expenses->id ]);
        Category::create(['name' => 'Memberships', 'slug' => 'memberships', 'parent_id' => $expenses->id ]);
        Category::create(['name' => 'Utilities', 'slug' => 'utilities', 'parent_id' => $expenses->id ]);
        Category::create(['name' => 'Car Repairs', 'slug' => 'car-repairs', 'parent_id' => $expenses->id ]);
    }
}

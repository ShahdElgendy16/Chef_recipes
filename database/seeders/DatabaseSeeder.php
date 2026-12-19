<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Favourite;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@chef-recipes.demo'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make(env('DEMO_ADMIN_PASSWORD', bin2hex(random_bytes(16)))),
            ]
        );

        $user = User::updateOrCreate(['name' => 'Demo User']);

        $recipes = [
            [
                'name' => 'Creamy Garlic Pasta',
                'ingredients' => 'Pasta, garlic, cream, parmesan, butter, parsley, salt, black pepper',
                'steps' => 'Cook pasta until al dente. Melt butter, saute garlic, add cream and simmer. Stir in parmesan, toss with pasta, season and garnish with parsley.',
                'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Classic Margherita Pizza',
                'ingredients' => 'Pizza dough, tomato sauce, mozzarella, fresh basil, olive oil, salt',
                'steps' => 'Stretch dough, spread tomato sauce, add mozzarella. Bake in a hot oven until the crust is golden, then top with basil and olive oil.',
                'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Chocolate Mug Cake',
                'ingredients' => 'Flour, cocoa powder, sugar, milk, oil, baking powder, vanilla, chocolate chips',
                'steps' => 'Mix dry ingredients in a mug, stir in milk, oil and vanilla. Add chocolate chips and microwave for about 90 seconds until set.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        $firstRecipe = null;
        foreach ($recipes as $data) {
            $recipe = Recipe::updateOrCreate(
                ['name' => $data['name']],
                [
                    'ingredients' => $data['ingredients'],
                    'steps' => $data['steps'],
                    'image' => $data['image'],
                    'admin_id' => $admin->id,
                ]
            );
            $firstRecipe ??= $recipe;
        }

        if ($firstRecipe) {
            Favourite::updateOrCreate([
                'user_id' => $user->id,
                'recipe_id' => $firstRecipe->id,
            ]);
        }
    }
}

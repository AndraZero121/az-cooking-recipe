<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeRating;
use App\Models\RecipeLike;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@azcook.com'],
            [
                'name' => 'Administrator AZCook',
                'username' => 'azcook-admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        $members = User::factory()->count(4)->create();

        $ingredientsData = [
            ['name' => 'Daging Sapi', 'default_unit' => 'kg'],
            ['name' => 'Santap Kental', 'default_unit' => 'ml'],
            ['name' => 'Cabe Merah', 'default_unit' => 'gr'],
            ['name' => 'Bawang Putih', 'default_unit' => 'siung'],
            ['name' => 'Telur Ayam', 'default_unit' => 'butir'],
            ['name' => 'Tepung Terigu', 'default_unit' => 'gr'],
            ['name' => 'Mentega', 'default_unit' => 'gr'],
            ['name' => 'Keju Parut', 'default_unit' => 'gr'],
        ];

        $ingredients = collect($ingredientsData)->mapWithKeys(function ($data) {
            $ingredient = Ingredient::firstOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['name'],
                    'default_unit' => $data['default_unit'],
                    'unit_hints' => [$data['default_unit']],
                ]
            );

            return [$ingredient->name => $ingredient];
        });

        $recipesData = [
            [
                'title' => 'Rendang Padang',
                'summary' => 'Rendang sapi autentik dengan bumbu rempah pekat.',
                'instructions' => "Masak santan dan bumbu halus hingga mendidih.\nMasukkan daging dan masak perlahan sampai menghitam.",
                'steps' => [
                    'Tumis bumbu hingga harum.',
                    'Masukkan santan lalu aduk rata.',
                    'Masukkan daging, masak sampai empuk.',
                ],
                'difficulty' => 'hard',
                'serving_size' => 6,
                'prep_minutes' => 30,
                'cook_minutes' => 180,
                'ingredients' => [
                    ['name' => 'Daging Sapi', 'quantity' => 1.0, 'unit' => 'kg'],
                    ['name' => 'Santap Kental', 'quantity' => 800, 'unit' => 'ml'],
                    ['name' => 'Cabe Merah', 'quantity' => 250, 'unit' => 'gr'],
                    ['name' => 'Bawang Putih', 'quantity' => 6, 'unit' => 'siung'],
                ],
            ],
            [
                'title' => 'Omelet Telur Keju',
                'summary' => 'Menu sarapan praktis yang gurih dan lembut.',
                'instructions' => "Kocok telur dan bumbu.\nMasak dengan mentega dan tambahkan keju.",
                'steps' => [
                    'Kocok telur dengan garam dan merica.',
                    'Lelehkan mentega dan masukkan telur.',
                    'Tambahkan keju dan lipat telur.',
                ],
                'difficulty' => 'easy',
                'serving_size' => 2,
                'prep_minutes' => 10,
                'cook_minutes' => 7,
                'ingredients' => [
                    ['name' => 'Telur Ayam', 'quantity' => 4, 'unit' => 'butir'],
                    ['name' => 'Mentega', 'quantity' => 30, 'unit' => 'gr'],
                    ['name' => 'Keju Parut', 'quantity' => 50, 'unit' => 'gr'],
                ],
            ],
        ];

        foreach ($recipesData as $index => $data) {
            $author = $members[$index % $members->count()];

            $recipe = Recipe::create([
                'user_id' => $author->id,
                'title' => $data['title'],
                'summary' => $data['summary'],
                'instructions' => $data['instructions'],
                'steps' => $data['steps'],
                'serving_size' => $data['serving_size'],
                'prep_minutes' => $data['prep_minutes'],
                'cook_minutes' => $data['cook_minutes'],
                'difficulty' => $data['difficulty'],
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => $admin->id,
                'published_at' => now(),
                'cover_image_path' => null,
            ]);

            foreach ($data['ingredients'] as $ingredientData) {
                $ingredient = $ingredients->get($ingredientData['name']);

                RecipeIngredient::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => $ingredient->id,
                    'quantity' => $ingredientData['quantity'],
                    'unit' => $ingredientData['unit'],
                ]);
            }

            Comment::create([
                'recipe_id' => $recipe->id,
                'author_name' => 'Food Lover',
                'author_email' => 'foodlover@example.com',
                'body' => 'Resepnya enak! sudah saya coba di rumah.',
            ]);

            $liker = $members->random();
            RecipeLike::firstOrCreate([
                'recipe_id' => $recipe->id,
                'user_id' => $liker->id,
            ]);

            Bookmark::firstOrCreate([
                'recipe_id' => $recipe->id,
                'user_id' => $liker->id,
            ]);

            RecipeRating::updateOrCreate(
                [
                    'recipe_id' => $recipe->id,
                    'user_id' => $liker->id,
                ],
                [
                    'rating' => rand(4, 5),
                ]
            );

            $recipe->refreshRatingAggregate();
        }
    }
}

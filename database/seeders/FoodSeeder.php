<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $foods = require database_path('seeders/data/foods.php');
        $activeNames = [];

        foreach ($foods as $food) {
            $imagePath = $this->resolveImagePath(
                $food['image_file'] ?? null,
                $food['image_url'] ?? null
            );

            if (!$imagePath) {
                continue;
            }

            $activeNames[] = $food['name'];

            Food::query()->updateOrCreate(
                ['name' => $food['name']],
                [
                    'description' => $food['description'],
                    'image_path' => $imagePath,
                    'calories' => $food['calories'] ?? null,
                    'price' => $food['price'] ?? null,
                ]
            );
        }

        if ($activeNames !== []) {
            Food::query()
                ->whereNotIn('name', $activeNames)
                ->delete();
        }
    }

    private function resolveImagePath(?string $imageFile, ?string $imageUrl): ?string
    {
        if ($imageFile) {
            $baseDirectory = trim((string) config('foodexpress.uploads.foods_dir', 'uploads/foods'), '/\\');
            $relativePath = $baseDirectory . '/' . ltrim($imageFile, '/\\');

            if (file_exists(public_path($relativePath))) {
                return $relativePath;
            }
        }

        return $imageUrl;
    }
}

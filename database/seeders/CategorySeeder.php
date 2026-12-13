<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Rock', 'icon' => '🎸', 'description' => 'Discos esenciales y grandes clásicos del rock.'],
            ['name' => 'Jazz', 'icon' => '🎷', 'description' => 'Ediciones imprescindibles para escuchar sin prisa.'],
            ['name' => 'Pop', 'icon' => '🎤', 'description' => 'Álbumes pop que dejaron huella.'],
            ['name' => 'Hip hop', 'icon' => '🎙️', 'description' => 'Voces y ritmos fundamentales del hip hop.'],
            ['name' => 'Electrónica', 'icon' => '🎛️', 'description' => 'Paisajes electrónicos en formato vinilo.'],
        ];

        $legacySlugs = [
            'rock' => 'audio',
            'jazz' => 'workspace',
            'pop' => 'wearables',
            'hip-hop' => 'outdoor',
        ];

        foreach ($categories as $position => $category) {
            $slug = Str::slug($category['name']);
            $record = Category::query()->where('slug', $slug)->first();

            if ($record === null && isset($legacySlugs[$slug])) {
                $record = Category::query()->where('slug', $legacySlugs[$slug])->first();
            }

            $record ??= new Category;
            $record->fill([...$category, 'slug' => $slug, 'position' => $position]);
            $record->save();
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()
            ->whereIn('slug', [
                'orbit-wireless-headphones',
                'pulse-bluetooth-speaker',
                'echo-studio-earbuds',
                'slate-mechanical-keyboard',
                'arc-ergonomic-mouse',
                'lumen-desk-lamp',
                'halo-monitor-stand',
                'trail-smartwatch',
                'flux-fitness-band',
                'summit-backpack-28l',
                'terra-insulated-bottle',
                'cinder-camp-stove',
                'abbey-road',
                'rumours',
                'nevermind',
                'kind-of-blue',
                'time-out',
                'thriller',
                'back-to-black',
                'illmatic',
                'to-pimp-a-butterfly',
                'discovery',
                'untrue',
                'selected-ambient-works-85-92',
                'anarchy',
                'placeres',
            ])
            ->update(['is_active' => false]);

        $products = [
            ['Hip hop', 'Vivir Para Contarlo', 'Violadores del Verso', 'BOA; Rap Solo', 2006, 'LP', 'Nuevo', 27.90, null, 8, '💿', '#d97706', true, 'Álbum de Violadores del Verso publicado en 2006 por BOA y Rap Solo; edición en vinilo.'],
            ['Hip hop', 'Genios', 'Violadores del Verso', 'Avoid Records', 1999, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#b45309', true, 'Álbum de Violadores del Verso publicado en 1999 por Avoid Records; edición en vinilo.'],
            ['Hip hop', '2005', 'SFDK', 'BOA; SFDK Records', 2005, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#ea580c', true, 'Álbum de SFDK publicado en 2005 por BOA y SFDK Records; edición en vinilo.'],
            ['Hip hop', 'Lista De Invitados', 'SFDK', 'BOA; SFDK Records', 2011, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#c2410c', true, 'Álbum de SFDK publicado en 2011 por BOA y SFDK Records; edición en vinilo.'],
            ['Hip hop', 'Los Veteranos', 'SFDK', 'BOA; SFDK Records', 2007, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#9a3412', true, 'Álbum de SFDK publicado en 2007 por BOA y SFDK Records; edición en vinilo.'],
            ['Hip hop', 'El Círculo', 'Kase.O', 'BOA', 2016, 'LP', 'Nuevo', 27.90, null, 8, '💿', '#7c3aed', true, 'Álbum de Kase.O publicado en 2016 por BOA; edición en vinilo.'],
            ['Hip hop', 'Doble Vida', 'Sho-Hai', 'BOA; Rap Solo', 2011, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#4f46e5', true, 'Álbum de Sho-Hai publicado en 2011 por BOA y Rap Solo; edición en vinilo.'],
            ['Hip hop', 'Silencio', 'Sho-Hai', null, 2026, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#4338ca', true, 'Álbum de Sho-Hai publicado en 2026; edición en vinilo.'],
            ['Hip hop', 'R De Rumba', 'R De Rumba', 'BOA', 2004, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#2563eb', true, 'Álbum de R De Rumba publicado en 2004 por BOA; edición en vinilo.'],
            ['Hip hop', 'Verso Municcione', 'Cloaka Company', 'Fünkdamental', 2003, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#0f766e', true, 'Álbum de Cloaka Company publicado en 2003 por Fünkdamental; edición en vinilo.'],
            ['Rock', 'Cuando Se Come Aquí?', 'Siniestro Total', 'DRO', 1982, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#dc2626', true, 'Álbum de Siniestro Total publicado en 1982 por DRO; edición en vinilo.'],
            ['Rock', 'Siniestro Total II', 'Siniestro Total', 'DRO', 1983, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#b91c1c', true, 'Álbum de Siniestro Total publicado en 1983 por DRO; edición en vinilo.'],
            ['Rock', 'En Beneficio De Todos', 'Siniestro Total', 'DRO', 1990, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#991b1b', true, 'Álbum de Siniestro Total publicado en 1990 por DRO; edición en vinilo.'],
            ['Rock', 'Me Gusta Como Andas', 'Siniestro Total', 'DRO', 1988, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#7f1d1d', true, 'Álbum de Siniestro Total publicado en 1988 por DRO; edición en vinilo.'],
            ['Rock', 'Tubthumper', 'Chumbawamba', 'EMI; EMI Electrola', 1997, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#16a34a', true, 'Álbum de Chumbawamba publicado en 1997 por EMI y EMI Electrola; edición en vinilo.'],
            ['Rock', 'Pictures Of Starving Children Sell Records', 'Chumbawamba', 'Agit Prop', 1986, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#166534', true, 'Álbum de Chumbawamba publicado en 1986 por Agit Prop; edición en vinilo.'],
            ['Rock', 'Never Mind The Ballots', 'Chumbawamba', 'Agit Prop', 1987, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#14532d', true, 'Álbum de Chumbawamba publicado en 1987 por Agit Prop; edición en vinilo.'],
            ['Rock', 'Slap!', 'Chumbawamba', 'Agit Prop', 1990, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#84cc16', true, 'Álbum de Chumbawamba publicado en 1990 por Agit Prop; edición en vinilo.'],
            ['Rock', 'Jesus H Christ', 'Chumbawamba', null, 1992, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#65a30d', true, 'Álbum de Chumbawamba publicado en 1992; edición en vinilo.'],
            ['Rock', 'Shh', 'Chumbawamba', 'Agit Prop', 1992, 'LP', 'Nuevo', 24.90, null, 8, '💿', '#4d7c0f', true, 'Álbum de Chumbawamba publicado en 1992 por Agit Prop; edición en vinilo.'],
        ];

        $coverReleaseGroups = [
            'Vivir Para Contarlo' => 'e6d5b398-0128-3226-abf1-a38bc8e1553f',
            'Genios' => 'd1c80155-f9df-3d2e-b3ea-75a7fec35534',
            '2005' => '5687b2a7-fe4b-36fc-bf37-2d511b241d03',
            'Lista De Invitados' => '8c7eb273-8f53-4848-85ff-c99a7476d013',
            'Los Veteranos' => 'ad0fbcaf-e827-3075-8e5d-5300f6de7ee7',
            'El Círculo' => '26107f2b-ec44-4848-9b47-0b9d9fab454e',
            'Doble Vida' => 'e3383db8-ca19-4a87-8ff9-c6f2aa100564',
            'Silencio' => '88610eba-1b16-4478-8aaa-95aa8afb007f',
            'R De Rumba' => '9ce54945-34af-3c07-8896-c83cebcfa735',
            'Verso Municcione' => 'f261c2e0-9c7a-30bd-8a3f-08fb3ff34d39',
            'Cuando Se Come Aquí?' => '19dcb051-fa1a-3cf2-8949-5235c44cee1b',
            'Siniestro Total II' => 'cbe400b9-319c-3e3b-830a-5f78a07b4bb6',
            'En Beneficio De Todos' => '5205d9c7-358e-3f2b-a1d6-afea54eafb85',
            'Me Gusta Como Andas' => '69a14b40-fc16-3416-828c-b0d32d2845a0',
            'Tubthumper' => 'b5679518-f45c-3a5f-b360-7a877a24af66',
            'Pictures Of Starving Children Sell Records' => '1c3624c9-5711-3af8-b5cf-aa42a3bce3ed',
            'Never Mind The Ballots' => 'a7e87f16-d5c8-323a-8afb-34aabb0f4e93',
            'Slap!' => 'bb676016-0668-3016-a5fe-1bc1a808aece',
            'Jesus H Christ' => '94ba6043-0c02-3cbe-9e15-34f1bd5a7c7b',
            'Shh' => '358abcd8-7819-3262-98c0-c3e4a7dcb035',
        ];

        $categories = Category::query()->pluck('id', 'name');

        foreach ($products as [$category, $name, $artist, $label, $year, $format, $condition, $price, $comparePrice, $stock, $icon, $accent, $featured, $description]) {
            Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$category] ?? null,
                    'name' => $name,
                    'artist' => $artist,
                    'record_label' => $label,
                    'release_year' => $year,
                    'format' => $format,
                    'condition' => $condition,
                    'sku' => 'VINYL-'.Str::upper(Str::slug($name, '')),
                    'description' => $description,
                    'price' => $price,
                    'compare_price' => $comparePrice,
                    'stock' => $stock,
                    'accent_color' => $accent,
                    'icon' => $icon,
                    'cover_image_url' => isset($coverReleaseGroups[$name])
                        ? 'https://coverartarchive.org/release-group/'.$coverReleaseGroups[$name].'/front'
                        : null,
                    'is_active' => true,
                    'is_featured' => $featured,
                ],
            );
        }
    }
}

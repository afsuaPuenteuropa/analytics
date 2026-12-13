<?php

namespace Database\Seeders;

use App\Models\ExceptionLog;
use Illuminate\Database\Seeder;

class ExceptionLogSeeder extends Seeder
{
    public function run(): void
    {
        ExceptionLog::query()->delete();

        $samples = [
            [
                'type' => 'RuntimeException',
                'message' => 'Unable to reach the payment provider gateway (sandbox).',
                'file' => app_path('Services/ExceptionRecorder.php'),
                'line' => 42,
                'code' => '500',
                'url' => config('app.url').'/checkout',
                'method' => 'POST',
            ],
            [
                'type' => 'Illuminate\Database\QueryException',
                'message' => 'SQLSTATE[HY000]: General error: 5 database is locked',
                'file' => base_path('vendor/laravel/framework/src/Illuminate/Database/Connection.php'),
                'line' => 812,
                'code' => 'HY000',
                'url' => config('app.url').'/products',
                'method' => 'GET',
            ],
            [
                'type' => 'ErrorException',
                'message' => 'Undefined array key "quantity"',
                'file' => app_path('Http/Controllers/CartController.php'),
                'line' => 57,
                'code' => '8',
                'url' => config('app.url').'/cart',
                'method' => 'PATCH',
            ],
        ];

        foreach ($samples as $index => $sample) {
            ExceptionLog::query()->create([
                ...$sample,
                'trace' => '#0 {main}',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (seed data)',
                'context' => ['seeded' => true],
                'created_at' => now()->subDays($index + 1)->subMinutes(random_int(0, 600)),
            ]);
        }
    }
}

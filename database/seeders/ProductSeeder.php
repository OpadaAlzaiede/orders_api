<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    private const int CHUNK = 1_000;

    public function run(): void
    {
        $total = (int) config('seeding.products');
        $now = now()->toDateTimeString();
        $faker = fake();

        for ($done = 0; $done < $total; $done += self::CHUNK) {
            $rows = [];

            for ($i = $done; $i < min($done + self::CHUNK, $total); $i++) {
                $rows[] = [
                    'sku' => sprintf('SKU-%06d', $i + 1),
                    'name' => rtrim($faker->sentence(3), '.'),
                    'description' => $faker->sentence(),
                    'price' => number_format(mt_rand(100, 50_000) / 100, 2, '.', ''),
                    'stock_quantity' => mt_rand(0, 1_000),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('products')->insert($rows);
        }

        $this->command->info(" products {$total}");
    }
}

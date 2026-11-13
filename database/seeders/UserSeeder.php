<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    private const int CHUNK = 1_000;

    public function run(): void
    {
        $total = (int) config('seeding.users');
        // Hashing is deliberately slow (bcrypt), so hash once and reuse it.
        $password = Hash::make('password');
        $now = now()->toDateTimeString();
        $faker = fake();

        $bar = $this->command->getOutput()->createProgressBar($total);
        $bar->setFormat(' users    %current%/%max% [%bar%] %elapsed%');

        for ($done = 0; $done < $total; $done += self::CHUNK) {
            $rows = [];

            for ($i = $done; $i < min($done + self::CHUNK, $total); $i++) {
                $name = $faker->name();
                $rows[] = [
                    'name' => $name,
                    // The counter keeps emails unique without Faker's slow unique().
                    'email' => Str::slug($name, '.').'.'.$i.'@example.com',
                    'email_verified_at' => $now,
                    'password' => $password,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('users')->insert($rows);
            $bar->advance(count($rows));
        }

        $bar->finish();
        $this->command->newLine();
    }
}

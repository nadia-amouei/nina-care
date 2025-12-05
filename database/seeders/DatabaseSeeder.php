<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $total = 1_000_000;
        $chunk = 1_000;

        $this->command->info("Seeding $total users with addresses in chunks of $chunk...");

        for ($i = 0; $i < $total; $i += $chunk) {
            $users = [];
            for ($j = 0; $j < $chunk; $j++) {
                $index = $i + $j;
                $users[] = [
                    'first_name' => $firstName = fake()->firstName(),
                    'last_name'  => $lastName = fake()->lastName(),
                    'email'      => "$firstName$lastName$index@example.com",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('users')->insert($users);

            $firstId = DB::table('users')->max('id') - $chunk + 1;
            $userIds = range($firstId, $firstId + $chunk - 1);

            $addresses = [];
            foreach ($userIds as $userId) {
                $addresses[] = [
                    'user_id'    => $userId,
                    'country'    => fake()->country(),
                    'city'       => fake()->city(),
                    'post_code'  => fake()->postcode(),
                    'street'     => fake()->streetAddress(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('addresses')->insert($addresses);

            $this->command->info("Inserted " . min($i + $chunk, $total) . " users and addresses so far...");
        }

        $this->command->info("Seeding complete!");
    }
}

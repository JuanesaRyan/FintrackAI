<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{User,Category};
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kategori bawaan bersifat global (user_id null) dan hanya dibuat sekali.
        Category::ensureDefaults();

        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo User', 'password' => Hash::make('password')]
        );
        $user->account()->firstOrCreate([], ['initial_balance' => 1000000]);

        $food = Category::whereNull('user_id')->where('name', 'Makanan & Minuman')->where('type', 'expense')->first();

        if ($food && ! $user->transactions()->where('description', 'Makan siang')->exists()) {
            $user->transactions()->create([
                'account_id' => $user->account->id,
                'category_id' => $food->id,
                'description' => 'Makan siang',
                'amount' => 25000,
                'type' => 'expense',
                'transaction_date' => now()->toDateString(),
            ]);
        }
    }
}

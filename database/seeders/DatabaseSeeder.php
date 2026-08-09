<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Expense;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Kategori
        $food = Category::create(['name' => 'Food & Beverage']);
        $transport = Category::create(['name' => 'Transport']);

        // Akun Admin[cite: 2]
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'terakhir@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Akun User Biasa[cite: 2]
        $user = User::create([
            'name' => 'Ana Pratama',
            'email' => 'sapaaja@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Seed Data Pengeluaran Sample[cite: 2]
        Expense::create([
            'user_id' => $user->id,
            'category_id' => $food->id,
            'expense_date' => now(),
            'amount' => 125000.50, //[cite: 2]
            'description' => 'Team lunch', //[cite: 2]
        ]);
    }
}

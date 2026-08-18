<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'id' => 50,
            'name' => 'John Doe',
            'phone' => '+201000000000',
            'email' => 'iHh6w@example.com',
        ]);
    }
}

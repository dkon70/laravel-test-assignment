<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::all()->first();

        Address::factory(5)->create()->each(function ($address) use ($user) {
            $address->users()->attach($user->id);
        });
    }
}

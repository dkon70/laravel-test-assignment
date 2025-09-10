<?php

namespace App\Services;

use App\Models\Address;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class UserAddressesService
{
    private const int MAX_ADDRESSES_PER_USER = 10;

    public function saveAddress(array $data, User $user): void
    {
        if (count($user->addresses) >= self::MAX_ADDRESSES_PER_USER) {
            throw ValidationException::withMessages([
                'address' => 'There are too many addresses'
            ]);
        }

        $address = Address::where('address', $data['address'])->first();

        if (!$address) {
            $address = Address::create([
                'address' => $data['address'],
            ]);
        }

        $user->addresses()->attach($address->id);
    }

    public function removeAddressFromUser(int $id, User $user): void
    {
        $user->addresses()->detach($id);
    }
}

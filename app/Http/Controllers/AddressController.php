<?php

namespace App\Http\Controllers;

use App\Http\Requests\Address\AddressRequest;
use App\Http\Requests\Address\DeleteAddressRequest;
use App\Services\AddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddressController extends Controller
{
    public function saveAddress(AddressRequest $request, AddressService $addressService): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $addressService->saveAddress($data, $user);

        return response()->json(null, Response::HTTP_CREATED);
    }

    public function getUserAddresses(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json(['addresses' => $user->addresses]);
    }

    public function deleteAddress(Request $request, AddressService $addressService, int $id): JsonResponse
    {
        $user = $request->user();

        $addressService->removeAddressFromUser($id, $user);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}

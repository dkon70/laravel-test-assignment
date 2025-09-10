<?php

namespace App\Http\Controllers;

use App\Http\Requests\DaData\DaDataSuggestionsRequest;
use App\Services\DaDataService;
use Illuminate\Http\JsonResponse;

class DaDataController extends Controller
{
    public function getSuggestions(DaDataSuggestionsRequest $request, DaDataService $daDataService): JsonResponse
    {
        $data = $request->validated();

        return response()->json($daDataService->getSuggestions($data['address']));
    }
}

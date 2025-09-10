<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class DaDataService
{
    private const string API_URL = 'https://suggestions.dadata.ru';
    private const string SUGGESTIONS_ENDPOINT = '/suggestions/api/4_1/rs/suggest/address';

    public function getSuggestions(?string $address): array
    {
        if (!$address) {
            return [];
        }

        return (array) $this->configureAuth()->post(self::API_URL . self::SUGGESTIONS_ENDPOINT, [
            'query' => $address,
        ])->json();
    }

    private function configureAuth(): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Token ' . Env::get('DADATA_TOKEN'),
        ]);
    }
}

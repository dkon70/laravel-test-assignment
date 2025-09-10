<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class DaDataService
{
    private const string API_URL = 'https://suggestions.dadata.ru';
    private const string SUGGESTIONS_ENDPOINT = '/suggestions/api/4_1/rs/suggest/address';

    public function getSuggestions(?string $address): array
    {
        if (!$address) {
            return [];
        }

        $cacheKey = 'dadata_' . md5($address);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($address) {
            return $this->configureAuth()->post(self::API_URL . self::SUGGESTIONS_ENDPOINT, [
                'query' => $address,
            ])->json();
        });
    }

    private function configureAuth(): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Token ' . Env::get('DADATA_TOKEN'),
        ]);
    }
}

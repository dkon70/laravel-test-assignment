<?php

namespace App\Http\Requests\DaData;

use Illuminate\Foundation\Http\FormRequest;

class DaDataSuggestionsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'address' => ['nullable', 'string'],
        ];
    }
}

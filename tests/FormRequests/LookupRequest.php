<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\FormRequests;

use Illuminate\Foundation\Http\FormRequest;

class LookupRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lookup' => [
                'nullable',
                'string',
            ],
        ];
    }
}

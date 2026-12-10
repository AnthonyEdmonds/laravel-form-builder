<?php

namespace AnthonyEdmonds\LaravelFormBuilder\FormRequests;

use Illuminate\Foundation\Http\FormRequest;

class LookupRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'term' => [
                'required',
                'string',
            ],
        ];
    }
}

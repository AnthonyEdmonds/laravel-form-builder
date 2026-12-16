<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Forms;

use AnthonyEdmonds\LaravelFormBuilder\Questions\Lookup;
use AnthonyEdmonds\LaravelFormBuilder\Tests\FormRequests\LookupRequest;

/** @property MyForm $form */
class LookupQuestion extends Lookup
{
    public static function key(): string
    {
        return 'lookup';
    }

    public function searchableFields(): array
    {
        return [
            'Name',
            'E-mail',
        ];
    }

    public function search(string $term): array
    {
        return match ($term) {
            'Blah' => [
                1 => ['Name' => 'Do'],
                2 => ['Name' => 'Ray'],
                3 => ['Name' => 'Me'],
            ],
            'Rah' => [
                4 => ['Name' => 'Far'],
                5 => ['Name' => 'So'],
                6 => ['Name' => 'La'],
            ],
            default => [],
        };
    }

    public function pageTitle(): string
    {
        return 'Find a user';
    }

    public function attribute(): string
    {
        return 'lookup';
    }

    public function formRequest(): string
    {
        return LookupRequest::class;
    }
}

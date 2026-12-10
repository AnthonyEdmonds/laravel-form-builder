<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Questions;

use AnthonyEdmonds\LaravelFormBuilder\FormRequests\LookupRequest;
use AnthonyEdmonds\LaravelFormBuilder\Helpers\Field;
use AnthonyEdmonds\LaravelFormBuilder\Items\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Session;

abstract class Lookup extends Question
{
    public const string SESSION_KEY = 'form_builder_lookup';

    public array $results = [];

    public string $term = '';

    /** @returns string[] A list of fields which can be searched by */
    abstract public function searchableFields(): array;

    /** @returns array[] A list of search results in [$key => [label => value, ...], ...] format */
    abstract public function search(string $term): array;

    /** @returns string The title for the page */
    abstract public function pageTitle(): string;

    /** @returns string The attribute on the model the looked up value is stored against */
    abstract public function attribute(): string;

    // Search
    /** @returns string The label for the search input */
    public function searchLabel(): string
    {
        return 'What would you like to search for?';
    }

    public function fields(): array
    {
        return [
            Field::input(
                'term',
                $this->searchLabel(),
            )
                ->setAttribute($this->attribute())
                ->setWidth(20),
        ];
    }

    public function loopingIsEnabled(): bool
    {
        return true;
    }

    public function searchFormRequest(): string
    {
        return LookupRequest::class;
    }

    // Save
    public function saveLabel(): string
    {
        return 'Search';
    }

    public function saveRoute(): string
    {
        return route('forms.task.questions.lookup.search', [
            $this->form::key(),
            $this->task::key(),
            static::key(),
        ]);
    }

    // Show
    public function title(): string
    {
        return $this->pageTitle();
    }

    public function hideTitle(): bool
    {
        return false;
    }

    public function blade(): string
    {
        return 'form-builder::lookup';
    }

    public function show(): View
    {
        $attribute = $this->attribute();

        $this->term = Session::get(self::SESSION_KEY)
            ?? $this->form->model->rawAnswer($attribute)
            ?? '';

        if (empty($this->term) === false) {
            $this->results = $this->search($this->term);
        }

        return parent::show()->with([
            'attribute' => $attribute,
            'columns' => array_keys(
                array_first($this->results) ?? [],
            ),
            'results' => $this->results,
            'searchableFields' => $this->searchableFields(),
            'selectLabel' => $this->selectLabel(),
            'selectLink' => route('forms.task.questions.save', [
                $this->form::key(),
                $this->task::key(),
                static::key(),
            ]),
            'term' => $this->term,
        ]);
    }

    public function selectLabel(): string
    {
        return 'Select';
    }
}

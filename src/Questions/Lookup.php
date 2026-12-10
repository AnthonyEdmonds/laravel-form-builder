<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Questions;

use AnthonyEdmonds\LaravelFormBuilder\Helpers\Field;
use AnthonyEdmonds\LaravelFormBuilder\Items\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Request;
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

    // Fields
    /** @returns string The label for the search input */
    public function searchLabel(): string
    {
        return 'What would you like to search for?';
    }

    public function fields(): array
    {
        return [
            Field::input(
                $this->attribute(),
                $this->searchLabel(),
            )->setWidth(20),
        ];
    }

    public function loopingIsEnabled(): bool
    {
        return true;
    }

    // Save
    public function saveLabel(): string
    {
        return 'Search';
    }

    public function applySave(FormRequest $formRequest): void
    {
        Session::flash(
            self::SESSION_KEY,
            $formRequest->input($this->attribute()),
        );

        Request::flash();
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
            'selectLink' => route('forms.task.questions.lookup.select', [
                $this->form::key(),
                $this->task::key(),
                static::key(),
            ]),
            'term' => $this->term,
        ]);
    }

    // Select result
    public function selectLabel(): string
    {
        return 'Select';
    }

    public function select(FormRequest $request): RedirectResponse
    {
        $this->applySelect($request);

        return $this->task->nextItem(static::key());
    }

    public function applySelect(FormRequest $request): void
    {
        $attribute = $this->attribute();
        $this->form->model->$attribute = $request->input($attribute);
    }
}

<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Questions;

use AnthonyEdmonds\LaravelFormBuilder\Helpers\Field;
use AnthonyEdmonds\LaravelFormBuilder\Items\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

abstract class Lookup extends Question
{
    public const string SESSION_KEY = 'form_builder_lookup';

    public array $results = [];

    public string $term = '';

    /** @returns string[] A list of fields which can be searched by */
    abstract public function searchableFields(): array;

    /**
     * Provide results in [[label => value, ...], ...] format
     * Results must contain a "key" index for selection purposes
     * @returns array[] A list of search results
     */
    abstract public function search(string $term): array;

    /** @returns string The title for the page */
    abstract public function pageTitle(): string;

    /** @returns string The attribute on the model the looked up value is stored against */
    abstract public function attribute(): string;

    public function fields(): array
    {
        return [
            Field::input(
                $this->attribute(),
                'What would you like to search for?',
            ),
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
            $formRequest->input('term'),
        );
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
        $this->term = Session::get(self::SESSION_KEY) ?? null;
        if (empty($this->term) === false) {
            $this->results = $this->search($this->term);
        }

        return parent::show()->with([
            'columns' => array_keys($this->results[0] ?? []),
            'results' => $this->results,
            'searchableFields' => $this->searchableFields(),
            'selectLabel' => $this->selectLabel(),
            'selectLink' => route('forms.task.questions.lookup.select', [
                $this->form,
                $this->task,
                $this,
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

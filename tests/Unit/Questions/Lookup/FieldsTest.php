<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Unit\Questions\Lookup;

use AnthonyEdmonds\LaravelFormBuilder\Items\Form;
use AnthonyEdmonds\LaravelFormBuilder\Questions\Lookup;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\LookupQuestion;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyForm;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyTask;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Models\MyModel;
use AnthonyEdmonds\LaravelFormBuilder\Tests\TestCase;

class FieldsTest extends TestCase
{
    protected Form $form;

    protected MyModel $model;

    protected Lookup $question;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = new MyModel();
        $this->form = new MyForm($this->model);
        $this->question = $this->form->tasks()
            ->task(MyTask::key())
            ->question(LookupQuestion::key());
    }

    public function test(): void
    {
        $this->assertField(
            [
                'label' => $this->question->searchLabel(),
                'name' => $this->question->attribute(),
                'width' => 20,
            ],
            $this->question->fields()[0],
        );
    }
}

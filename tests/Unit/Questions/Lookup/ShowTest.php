<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Unit\Questions\Lookup;

use AnthonyEdmonds\LaravelFormBuilder\Items\Form;
use AnthonyEdmonds\LaravelFormBuilder\Questions\Lookup;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\LookupQuestion;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyForm;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyTask;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Models\MyModel;
use AnthonyEdmonds\LaravelFormBuilder\Tests\TestCase;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Session;

class ShowTest extends TestCase
{
    protected Form $form;

    protected MyModel $model;

    protected Lookup $question;

    protected View $view;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = new MyModel();
        $this->form = new MyForm($this->model);
        $this->question = $this->form->tasks()
            ->task(MyTask::key())
            ->question(LookupQuestion::key());
    }

    public function testTermFromSession(): void
    {
        Session::put(Lookup::SESSION_KEY, 'Blah');

        $this->view = $this->question->show();

        $data = $this->view->getData();

        $this->assertEquals(
            $this->question->attribute(),
            $data['attribute'],
        );

        $this->assertEquals(
            ['Name'],
            $data['columns'],
        );

        $this->assertEquals(
            [
                1 => ['Name' => 'Do'],
                2 => ['Name' => 'Ray'],
                3 => ['Name' => 'Me'],
            ],
            $data['results'],
        );

        $this->assertEquals(
            $this->question->searchableFields(),
            $data['searchableFields'],
        );

        $this->assertEquals(
            $this->question->selectLabel(),
            $data['selectLabel'],
        );

        $this->assertEquals(
            route('forms.task.questions.save', [
                $this->question->form::key(),
                $this->question->task::key(),
                $this->question::key(),
            ]),
            $data['selectLink'],
        );

        $this->assertEquals(
            'Blah',
            $data['term'],
        );
    }

    public function testTermFromModel(): void
    {
        $this->model->lookup = 'Rah';

        $this->view = $this->question->show();

        $data = $this->view->getData();

        $this->assertEquals(
            [
                4 => ['Name' => 'Far'],
                5 => ['Name' => 'So'],
                6 => ['Name' => 'La'],
            ],
            $data['results'],
        );
    }

    public function testBlankTerm(): void
    {
        $this->view = $this->question->show();

        $data = $this->view->getData();

        $this->assertEquals(
            [],
            $data['results'],
        );
    }
}

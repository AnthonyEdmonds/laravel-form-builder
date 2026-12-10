<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Unit\Items\Task\CanSummarise;

use AnthonyEdmonds\LaravelFormBuilder\Items\Form;
use AnthonyEdmonds\LaravelFormBuilder\Items\Task;
use AnthonyEdmonds\LaravelFormBuilder\Items\Tasks;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyForm;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Models\MyModel;
use AnthonyEdmonds\LaravelFormBuilder\Tests\TestCase;

class SummariseTest extends TestCase
{
    protected Form $form;

    protected MyModel $model;

    protected Tasks $tasks;

    protected Task $task;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = new MyModel();
        $this->model->id = 1;

        $this->form = new MyForm($this->model);
        $this->tasks = $this->form->tasks();
        $this->task = $this->tasks->task('my-task');
        $this->task->group = 'Potato';
    }

    public function test(): void
    {
        $this->assertEquals(
            [
                'actions' => [
                    'change' => [
                        'label' => $this->task->changeLabel(),
                        'url' => $this->task->route(),
                    ],
                ],
                'colour' => $this->task->statusColour()->value,
                'group' => $this->task->group,
                'id' => $this->task->key,
                'list' => array_merge(
                    $this->task->question('name-question')->summarise(true, true),
                    $this->task->question('age-question')->summarise(true, true),
                    $this->task->question('birthday-question')->summarise(true, true),
                    $this->task->question('upload-files')->summarise(true, true),
                    $this->task->question('lookup')->summarise(true, true),
                ),
                'status' => $this->task->status()->value,
                'title' => $this->task->label(),
            ],
            $this->task->summarise(true, true),
        );
    }
}

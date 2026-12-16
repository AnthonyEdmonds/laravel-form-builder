<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Unit\Controllers\Form;

use AnthonyEdmonds\LaravelFormBuilder\Controllers\FormController;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyForm;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Models\MyModel;
use AnthonyEdmonds\LaravelFormBuilder\Tests\TestCase;
use Illuminate\Http\RedirectResponse;

class SubmitTest extends TestCase
{
    protected FormController $controller;

    protected MyModel $model;

    protected RedirectResponse $redirect;

    protected function setUp(): void
    {
        parent::setUp();

        $this->useDatabase();
        $this->useFileStores();

        $this->model = new MyModel();
        $this->model->name = 'Bob';
        $this->model->age = 3;
        $this->model->birthday = '2025-12-12';
        $this->model->colour = 'green';
        $this->model->files->add($this->makeFile());
        $this->model->lookup = 'Blah';
        $this->startFormSession($this->model);

        $this->controller = new FormController();
        $this->redirect = $this->controller->submit(MyForm::key());
    }

    public function test(): void
    {
        $this->assertEquals(
            route('forms.confirmation.show', MyForm::key()),
            $this->redirect->getTargetUrl(),
        );
    }
}

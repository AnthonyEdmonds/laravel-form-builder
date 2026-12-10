<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Unit\Controllers\Lookup;

use AnthonyEdmonds\LaravelFormBuilder\Controllers\LookupController;
use AnthonyEdmonds\LaravelFormBuilder\FormRequests\LookupRequest;
use AnthonyEdmonds\LaravelFormBuilder\Questions\Lookup;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\LookupQuestion;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyForm;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Forms\MyTask;
use AnthonyEdmonds\LaravelFormBuilder\Tests\Models\MyModel;
use AnthonyEdmonds\LaravelFormBuilder\Tests\TestCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

class SearchTest extends TestCase
{
    protected LookupRequest $request;

    protected LookupController $controller;

    protected RedirectResponse $redirect;

    protected MyModel $model;

    protected Lookup $question;

    protected function setUp(): void
    {
        parent::setUp();

        $this->useFileStores();
        $this->useDatabase();
        $this->model = $this->startFormSession();

        $this->request = new LookupRequest([
            'lookup' => 'my-term',
        ]);

        $this->question = $this->model->form()
            ->tasks()
            ->task(MyTask::key())
            ->question(LookupQuestion::key());

        $this->controller = new LookupController();

        $this->redirect = $this->controller->search(
            $this->request,
            MyForm::key(),
            MyTask::key(),
            LookupQuestion::key(),
        );
    }

    public function test(): void
    {
        $this->assertEquals(
            'my-term',
            Session::get(Lookup::SESSION_KEY),
        );

        $this->assertEquals(
            $this->question->route(),
            $this->redirect->getTargetUrl(),
        );
    }
}

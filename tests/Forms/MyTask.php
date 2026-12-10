<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Tests\Forms;

use AnthonyEdmonds\LaravelFormBuilder\Items\Task;

/** @property MyForm $form */
class MyTask extends Task
{
    public static function key(): string
    {
        return 'my-task';
    }

    public function label(): string
    {
        return 'My task';
    }

    public function questions(): array
    {
        return [
            NameQuestion::class,
            AgeQuestion::class,
            BirthdayQuestion::class,
            UploadFilesQuestion::class,
            LookupQuestion::class,
        ];
    }

    public function cannotStart(): bool
    {
        return $this->form->model->cannot_start === true;
    }

    public function isNotRequired(): bool
    {
        return $this->form->model->not_required === true;
    }
}

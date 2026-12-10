<?php

namespace AnthonyEdmonds\LaravelFormBuilder\Controllers;

use AnthonyEdmonds\LaravelFormBuilder\Items\Form;
use AnthonyEdmonds\LaravelFormBuilder\Questions\Lookup;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;

class LookupController extends Controller
{
    use AuthorizesRequests;

    public function select(
        FormRequest $request,
        string $formKey,
        string $taskKey,
        string $questionKey,
    ): RedirectResponse {
        /** @var Lookup $question */
        $question = Form::load($formKey)
            ->checkAccess()
            ->tasks()
            ->task($taskKey)
            ->question($questionKey);

        return $question->select($request);
    }
}

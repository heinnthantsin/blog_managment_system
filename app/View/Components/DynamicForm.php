<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DynamicForm extends Component
{
    /**
     * @var array Fields configuration
     */
    public array $fields;
    public string $action;
    public string $method;
    public string $submitLabel;
    public array $formAttrs;

    /**
     * fields: [
     *   ['name'=>'email','label'=>'Email','type'=>'email','value'=>old('email'),'placeholder'=>'','options'=>[], 'attrs'=>[]],
     *   ...
     * ]
     */
    public function __construct(array $fields = [], string $action = '#', string $method = 'POST', string $submitLabel = 'Submit', array $formAttrs = [])
    {
        $this->fields = $fields;
        $this->action = $action;
        $this->method = strtoupper($method);
        $this->submitLabel = $submitLabel;
        $this->formAttrs = $formAttrs;
    }

    public function render()
    {
        return view('components.dynamic-form');
    }
}
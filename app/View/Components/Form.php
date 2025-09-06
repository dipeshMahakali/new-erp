<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Form extends Component
{
    public $id;
    public $method;
    public $action;
    public $enctype;
    public $hasSubmit; // whether to show submit button by default

    public function __construct(
        $id = null,
        $method = 'POST',
        $action = '',
        $enctype = null,
        $hasSubmit = false
    ) {
        $this->id = $id;
        $this->method = $method;
        $this->action = $action;
        $this->enctype = $enctype;
        $this->hasSubmit = $hasSubmit;
    }

    public function render()
    {
        return view('components.form');
    }
}

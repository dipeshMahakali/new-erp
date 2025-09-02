<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Button extends Component
{
    public $label;
    public $icon;
    public $type;
    public $spinner;
    public $formMode;

    public function __construct($label = 'Save', $type = 'button', $icon = null, $spinner = false, $formMode = null)
    {
        $this->label = $label;
        $this->type = $type;
        $this->icon = $icon;
        $this->spinner = $spinner;
        $this->formMode = $formMode;
    }

    public function render()
    {
        return view('components.button');
    }
}



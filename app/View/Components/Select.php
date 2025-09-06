<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Select extends Component
{
    public $name;
    public $options;
    public $selected;
    public $required;
    public $disabled;
    public $id;
    public $class;
    public $placeHolder;

    public function __construct(
        $name,
        $options = [],
        $selected = null,
        $required = false,
        $disabled = false,
        $id = null,
        $class = '',
        $placeHolder = ''
    ) {
        $this->name = $name;
        $this->options = $options;
        $this->selected = $selected;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->id = $id ?? $name;
        $this->class = $class;
        $this->placeHolder = $placeHolder;
    }

    public function render()
    {
        return view('components.select');
    }
}

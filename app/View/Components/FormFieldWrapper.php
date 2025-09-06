<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FormFieldWrapper extends Component
{
    public $id, $label, $colClass, $required;


    public function __construct($id = null, $label = null, $colClass = null, $required = false)
    {
        $this->id = $id;
        $this->label = $label;
        $this->colClass = $colClass;
        $this->required = $required;
    }

    public function render()
    {
        return view('components.form-field-wrapper');
    }
}

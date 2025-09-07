<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Modal extends Component
{
    public $id;
    public $title;
    public $size; // e.g., 'modal-lg', 'modal-sm', etc.
    public $backdrop;
    public $keyboard;
    public $footerButtons; // optional array of buttons
    public $formId; // optional form id

    public function __construct(
        $id,
        $title = '',
        $size = 'modal-lg',
        $backdrop = 'static',
        $keyboard = false,
        $footerButtons = [],
        $formId = null
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->size = $size;
        $this->backdrop = $backdrop;
        $this->keyboard = $keyboard;
        $this->footerButtons = $footerButtons;
        $this->formId = $formId;
    }

    public function render()
    {
        return view('components.modal');
    }
}

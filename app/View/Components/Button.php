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
    public $form;
    public $id;
    public $editLabel;
    public $saveLabel;

    public function __construct(
        $label = null, 
        $type = 'button', 
        $icon = null, 
        $spinner = true, 
        $formMode = null,
        $form = null,
        $id = null,
        $editLabel = null,
        $saveLabel = null
    ) {
        $this->label = $label;
        $this->type = $type;
        $this->icon = $icon;
        $this->spinner = $spinner;
        $this->formMode = $formMode;
        $this->form = $form;
        $this->id = $id;
        $this->editLabel = $editLabel ?: __('buttons.common.update');
        $this->saveLabel = $saveLabel ?: __('buttons.common.save');
    }

    public function render()
    {
        return view('components.button');
    }

    /**
     * Get the button label based on form mode
     */
    public function getButtonLabel()
    {
        if ($this->label) {
            return $this->label;
        }

        if ($this->formMode === 'edit') {
            return $this->editLabel;
        }

        return $this->saveLabel;
    }

    /**
     * Get merged attributes for the button
     */
    public function getButtonAttributes()
    {
        $baseClasses = 'btn btn-primary';
        
        if ($this->attributes->has('class')) {
            $baseClasses = $this->attributes->get('class');
        }

        $attributes = [
            'type' => $this->type,
            'class' => $baseClasses
        ];

        if ($this->form) {
            $attributes['form'] = $this->form;
        }

        if ($this->id) {
            $attributes['id'] = $this->id;
        }

        return $attributes;
    }
}
<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Checkbox extends Component
{
    public string $name;
    public ?string $id;
    public string $label;
    public bool $checked;
    public bool $disabled;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $name,
        string $label = '',
        ?string $id = null,
        bool $checked = false,
        bool $disabled = false
    ) {
        $this->name = $name;
        $this->label = $label;
        $this->id = $id ?? $name;
        $this->checked = $checked;
        $this->disabled = $disabled;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.checkbox');
    }
}

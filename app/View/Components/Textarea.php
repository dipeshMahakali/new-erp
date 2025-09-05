<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Textarea extends Component
{
    public string $name;
    public ?string $id;
    public string $label;
    public ?string $placeholder;
    public ?string $value;
    public int $rows;
    public bool $disabled;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $name,
        string $label = '',
        ?string $id = null,
        ?string $placeholder = null,
        ?string $value = null,
        int $rows = 3,
        bool $disabled = false
    ) {
        $this->name = $name;
        $this->label = $label;
        $this->id = $id ?? $name;
        $this->placeholder = $placeholder;
        $this->value = $value;
        $this->rows = $rows;
        $this->disabled = $disabled;
    }

    public function render()
    {
        return view('components.textarea');
    }
}

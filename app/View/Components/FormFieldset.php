<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormFieldset extends Component
{
    public string $title;
    public string $fieldsetClass;
    public string $legendClass;
    public string $rowClass;
    public string $id;

    /**
     * Create a new component instance.
     *
     * @param string $title
     * @param string $fieldsetClass
     * @param string $legendClass
     * @param string $rowClass
     */
    public function __construct(
        string $title,
        string $fieldsetClass = '',
        string $legendClass = '',
        string $rowClass = '',
        string $id = ''
    ) {
        $this->title = $title;
        $this->fieldsetClass = $fieldsetClass;
        $this->legendClass = $legendClass;
        $this->rowClass = $rowClass;
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-fieldset');
    }
}

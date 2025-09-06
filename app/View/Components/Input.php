<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Input extends Component
{
    public $type;
    public $name;
    public $id;
    public $value;
    public $placeholder;
    public $label;
    public $required;
    public $readonly;
    public $disabled;
    public $min;
    public $max;
    public $step;
    public $maxlength;
    public $minlength;
    public $pattern;
    public $multiple;
    public $accept;
    public $autocomplete;
    public $autofocus;
    public $formMode;
    public $data;
    public $dataKey;
    public $defaultValue;
    public $helpText;
    public $errorBag;
    public $showLabel;
    public $labelClass;
    public $containerClass;
    public $inputClass;
    public $wrapperClass;

    public function __construct(
        $type = 'text',
        $name = null,
        $id = null,
        $value = null,
        $placeholder = null,
        $label = null,
        $required = false,
        $readonly = false,
        $disabled = false,
        $min = null,
        $max = null,
        $step = null,
        $maxlength = null,
        $minlength = null,
        $pattern = null,
        $multiple = false,
        $accept = null,
        $autocomplete = null,
        $autofocus = false,
        $formMode = null,
        $data = null,
        $dataKey = null,
        $defaultValue = null,
        $helpText = null,
        $errorBag = 'default',
        $showLabel = false,
        $labelClass = 'form-label',
        $containerClass = 'mb-3',
        $inputClass = 'form-control',
        $wrapperClass = null
    ) {
        $this->type = $type;
        $this->name = $name;
        $this->id = $id ?: $name;
        $this->value = $value;
        $this->placeholder = $placeholder;
        $this->label = $label ?: ucfirst(str_replace('_', ' ', $name ?? ''));
        $this->required = $required;
        $this->readonly = $readonly;
        $this->disabled = $disabled;
        $this->min = $min;
        $this->max = $max;
        $this->step = $step;
        $this->maxlength = $maxlength;
        $this->minlength = $minlength;
        $this->pattern = $pattern;
        $this->multiple = $multiple;
        $this->accept = $accept;
        $this->autocomplete = $autocomplete;
        $this->autofocus = $autofocus;
        $this->formMode = $formMode;
        $this->data = $data;
        $this->dataKey = $dataKey ?: $name;
        $this->defaultValue = $defaultValue;
        $this->helpText = $helpText;
        $this->errorBag = $errorBag;
        $this->showLabel = $showLabel;
        $this->labelClass = $labelClass;
        $this->containerClass = $containerClass;
        $this->inputClass = $inputClass;
        $this->wrapperClass = $wrapperClass;
    }

    public function render()
    {
        return view('components.input');
    }

    /**
     * Get the input value with proper fallback logic
     */
    public function getInputValue()
    {
        // Priority: explicit value > old input > data object > default value
        if ($this->value !== null) {
            return $this->value;
        }

        if (old($this->name) !== null) {
            return old($this->name);
        }

        if ($this->data && $this->dataKey) {
            $value = data_get($this->data, $this->dataKey);
            if ($value !== null) {
                return $value;
            }
        }

        return $this->defaultValue;
    }

    /**
     * Check if input should be readonly based on form mode
     */
    public function isReadonly()
    {
        return $this->readonly || $this->formMode === 'view';
    }

    /**
     * Get input classes with error state
     */
    public function getInputClasses()
    {
        $classes = $this->inputClass;

        // Merge type-specific class
        if ($this->type === 'number') {
            $classes .= ' enter-input number';
        }

        // Merge any external class passed via Blade `class=""`
        if (isset($this->attributes['class'])) {
            $classes .= ' ' . $this->attributes['class'];
        }

        // Add error class if validation error exists
        if ($this->hasError()) {
            $classes .= ' is-invalid';
        }

        return trim($classes);
    }


    /**
     * Check if field has validation error
     */
    public function hasError()
    {
        return $this->name && $errors = session('errors') ?
            $errors->getBag($this->errorBag)->has($this->name) : false;
    }

    /**
     * Get validation error message
     */
    public function getError()
    {
        if (!$this->hasError()) {
            return null;
        }

        $errors = session('errors');
        return $errors->getBag($this->errorBag)->first($this->name);
    }

    /**
     * Get all input attributes
     */
    public function getInputAttributes()
    {
        $attributes = [
            'type' => $this->type,
            'class' => $this->getInputClasses(),
        ];

        if ($this->name) $attributes['name'] = $this->name;
        if ($this->id) $attributes['id'] = $this->id;
        if ($this->placeholder) $attributes['placeholder'] = $this->placeholder;
        if ($this->isReadonly()) $attributes['readonly'] = true;
        if ($this->disabled) $attributes['disabled'] = true;
        if ($this->required) $attributes['required'] = true;
        if ($this->min !== null) $attributes['min'] = $this->min;
        if ($this->max !== null) $attributes['max'] = $this->max;
        if ($this->step !== null) $attributes['step'] = $this->step;
        if ($this->maxlength) $attributes['maxlength'] = $this->maxlength;
        if ($this->minlength) $attributes['minlength'] = $this->minlength;
        if ($this->pattern) $attributes['pattern'] = $this->pattern;
        if ($this->multiple) $attributes['multiple'] = true;
        if ($this->accept) $attributes['accept'] = $this->accept;
        if ($this->autocomplete) $attributes['autocomplete'] = $this->autocomplete;
        if ($this->autofocus) $attributes['autofocus'] = true;

        // Set value
        $value = $this->getInputValue();
        if ($value !== null) {
            $attributes['value'] = $value;
        }

        return $attributes;
    }
}

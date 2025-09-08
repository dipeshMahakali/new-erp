<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Label extends Component
{
    public $for;
    public $text;
    public $required;
    public $optional;
    public $requiredText;
    public $optionalText;
    public $requiredClass;
    public $optionalClass;
    public $labelClass;
    public $tooltip;
    public $tooltipPosition;
    public $icon;
    public $iconPosition;
    public $iconClass;
    public $name;
    public $hide;
    public $badge;
    public $badgeClass;
    public $badgeText;
    public $help;
    public $helpClass;
    public $size;

    public function __construct(
        $for = null,
        $text = null,
        $required = false,
        $optional = false,
        $requiredText = '*',
        $optionalText = '(optional)',
        $requiredClass = 'text-danger',
        $optionalClass = 'text-muted',
        $labelClass = 'form-label text-primary-emphasis',
        $tooltip = null,
        $tooltipPosition = 'top',
        $icon = null,
        $iconPosition = 'before',
        $iconClass = '',
        $name = null,
        $hide = false,
        $badge = null,
        $badgeClass = 'badge bg-secondary',
        $badgeText = null,
        $help = null,
        $helpClass = 'text-muted small',
        $size = null
    ) {
        $this->for = $for ?: $name;
        $this->text = $text ?: ($name ? ucfirst(str_replace('_', ' ', $name)) : '');
        $this->required = $required;
        $this->optional = $optional;
        $this->requiredText = $requiredText;
        $this->optionalText = $optionalText;
        $this->requiredClass = $requiredClass;
        $this->optionalClass = $optionalClass;
        $this->labelClass = $labelClass;
        $this->tooltip = $tooltip;
        $this->tooltipPosition = $tooltipPosition;
        $this->icon = $icon;
        $this->iconPosition = $iconPosition;
        $this->iconClass = $iconClass;
        $this->name = $name;
        $this->hide = $hide;
        $this->badge = $badge;
        $this->badgeClass = $badgeClass;
        $this->badgeText = $badgeText ?: $badge;
        $this->help = $help;
        $this->helpClass = $helpClass;
        $this->size = $size;
    }

    public function render()
    {
        return view('components.label');
    }

    /**
     * Get label classes with size modifier
     */
    public function getLabelClasses()
    {
        $classes = $this->labelClass;

        // Add size classes
        if ($this->size) {
            switch ($this->size) {
                case 'sm':
                case 'small':
                    $classes .= ' form-label-sm';
                    break;
                case 'lg':
                case 'large':
                    $classes .= ' form-label-lg';
                    break;
            }
        }

        return $classes;
    }

    /**
     * Get tooltip attributes
     */
    public function getTooltipAttributes()
    {
        if (!$this->tooltip) {
            return [];
        }

        return [
            'data-bs-toggle' => 'tooltip',
            'data-bs-placement' => $this->tooltipPosition,
            'title' => $this->tooltip
        ];
    }

    /**
     * Check if label should be hidden
     */
    public function shouldHide()
    {
        return $this->hide || (!$this->text && !$this->icon);
    }

    /**
     * Get icon classes
     */
    public function getIconClasses()
    {
        $classes = $this->iconClass;
        
        if ($this->iconPosition === 'before') {
            $classes .= ' me-1';
        } else {
            $classes .= ' ms-1';
        }

        return trim($classes);
    }

    /**
     * Get all label attributes
     */
    public function getLabelAttributes()
    {
        $attributes = [
            'class' => $this->getLabelClasses(),
        ];

        if ($this->for) {
            $attributes['for'] = $this->for;
        }

        // Merge tooltip attributes
        $attributes = array_merge($attributes, $this->getTooltipAttributes());

        return $attributes;
    }
}
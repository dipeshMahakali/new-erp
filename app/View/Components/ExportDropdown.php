<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ExportDropdown extends Component
{
    public $permissions;   // Array of permissions for @canany
    public $label;         // Button label
    public $actions;       // List of actions with keys: ['label'=>'Print','permission'=>'xxx','id'=>'printBtn','svg'=>'...']

    public function __construct($permissions = [], $label = 'Export', $actions = [])
    {
        $this->permissions = $permissions;
        $this->label = $label;
        $this->actions = $actions;
    }

    public function render()
    {
        return view('components.export-dropdown');
    }
}

<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputFields extends Component
{
    /**
     * Create a new component instance.
     */

    public $type;
    public $label;
    public $name;
    public $icon;
    public $placeholder;
    public function __construct($type, $label, $name, $icon, $placeholder)
    {
        $this->type = $type;
        $this->label = $label;
        $this->name = $name;
        $this->icon = $icon;
        $this->placeholder = $placeholder;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input-fields');
    }
}

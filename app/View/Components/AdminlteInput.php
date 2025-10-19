<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminlteInput extends Component
{
    public $name, $label, $value, $placeholder, $id, $type;

    public function __construct($name, $label = null, $value = null, $placeholder = null, $id = null, $type = 'text')
    {
        $this->name = $name;
        $this->label = $label;
        $this->value = $value;
        $this->placeholder = $placeholder;
        $this->id = $id;
        $this->type = $type;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.adminlte-input');
    }
}

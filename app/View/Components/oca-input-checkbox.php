<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class OcaInputCheckbox extends Component
{
    public $inputLabel;
    public $inputName;
    public $inputChecked;

    public function __construct($inputLabel, $inputName, $inputChecked="")
    {
        $this->inputLabel = $inputLabel;
        $this->inputName = $inputName;
        $this->inputChecked = $inputChecked;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.oca-input-checkbox');
    }
}

<?php

namespace App\View\Components;

use App\Models\SpinComponent;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Spin extends Component
{
    
    public function __construct()
    {
        //
    }
    
    public function getSpinRecords(){
        return SpinComponent::get();
    }
    
    public function render(): View|Closure|string
    {
        return view('components.spin' , [
            'spin' => $this->getSpinRecords()
        ]);
    }
}

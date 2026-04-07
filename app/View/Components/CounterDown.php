<?php
namespace App\View\Components;

use App\Models\CountdownDeal;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CounterDown extends Component
{

    public function __construct() {}

     public function getCounter()
     {
        return CountdownDeal::first();
     }


    public function render(): View
    {
        return view('components.counter-down', ['counter' => $this->getCounter()]);
    }
}

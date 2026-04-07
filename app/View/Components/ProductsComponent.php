<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ProductsComponent extends Component
{
    public ?string $title;
    public $route1;
    public $route2;
    public $data;

    public function __construct(?string $title = null, $route1 = null, $route2 = null, $data)
    {
        $this->title = $title;
        $this->route1 = $route1;
        $this->route2 = $route2;
        $this->data  = $data;
    }

    public function render()
    {
        return view('components.products-component', [
            'products' => $this->data,
            'title'    => $this->title,
            'route1'   => $this->route1, // cart.store
            'route2'   => $this->route2, // wishlist.toggle
        ]);
    }
}

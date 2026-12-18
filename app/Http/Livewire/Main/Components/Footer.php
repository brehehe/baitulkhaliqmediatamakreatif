<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\About;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        return view('livewire.main.components.footer',
        [
            'about' => About::find(1),
        ]);
    }
}

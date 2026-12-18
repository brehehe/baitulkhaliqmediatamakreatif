<?php

namespace App\Http\Livewire\Main\Tentang;

use App\Models\About;
use Livewire\Component;

class Logo extends Component
{
    public function render()
    {
        return view('livewire.main.tentang.logo',
        [
            'logo' => About::find(1),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

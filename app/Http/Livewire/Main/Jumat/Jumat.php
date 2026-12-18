<?php

namespace App\Http\Livewire\Main\Jumat;

use App\Models\Jumat as Jumats;
use Livewire\Component;

class Jumat extends Component
{
    public function render()
    {
        return view('livewire.main.jumat.jumat',
        [
            'jumats' => Jumats::orderBy('id', 'desc')
                        ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

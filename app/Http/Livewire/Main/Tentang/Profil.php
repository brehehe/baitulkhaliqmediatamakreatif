<?php

namespace App\Http\Livewire\Main\Tentang;

use App\Models\About;
use Livewire\Component;

class Profil extends Component
{
    public function render()
    {
        return view('livewire.main.tentang.profil',
        [
            'profil' => About::find(1),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

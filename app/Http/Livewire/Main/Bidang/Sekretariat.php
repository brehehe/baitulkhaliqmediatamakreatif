<?php

namespace App\Http\Livewire\Main\Bidang;

use Livewire\Component;

class Sekretariat extends Component
{
    public function mount()
    {
        abort(503);
    }

    public function render()
    {
        return view('livewire.main.bidang.sekretariat')
        ->extends('layouts.main.app')
        ->section('content');
    }
}

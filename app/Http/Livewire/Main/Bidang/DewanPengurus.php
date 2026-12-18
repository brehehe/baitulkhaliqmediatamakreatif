<?php

namespace App\Http\Livewire\Main\Bidang;

use Livewire\Component;

class DewanPengurus extends Component
{
    public function mount()
    {
        abort(503);
    }
    
    public function render()
    {
        return view('livewire.main.bidang.dewan-pengurus')
        ->extends('layouts.main.app')
        ->section('content');
    }
}

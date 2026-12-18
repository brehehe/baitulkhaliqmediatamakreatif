<?php

namespace App\Http\Livewire\Main\Laporan;

use Livewire\Component;

class Donatur extends Component
{
    public function render()
    {
        return view('livewire.main.laporan.donatur')
        ->extends('layouts.main.app')
        ->section('content');
    }
}

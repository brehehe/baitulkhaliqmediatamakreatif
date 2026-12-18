<?php

namespace App\Http\Livewire\Main\Progress;

use App\Models\Progress as Data;
use Livewire\Component;

class Progress extends Component
{
    public function render()
    {
        return view('livewire.main.progress.progress',
        [
            'progress' => Data::orderBy('id', 'desc')
                          ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

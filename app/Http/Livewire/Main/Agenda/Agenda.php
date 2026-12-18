<?php

namespace App\Http\Livewire\Main\Agenda;

use App\Models\Agenda as Agendas;
use Livewire\Component;

class Agenda extends Component
{
    public function render()
    {
        return view('livewire.main.agenda.agenda',
        [
            'agendas' => Agendas::orderBy('id', 'desc')
                         ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

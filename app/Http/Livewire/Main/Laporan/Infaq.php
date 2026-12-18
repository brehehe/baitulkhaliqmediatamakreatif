<?php

namespace App\Http\Livewire\Main\Laporan;

use App\Models\Infaq as Infaqs;
use Livewire\Component;

class Infaq extends Component
{
    public function render()
    {
        return view('livewire.main.laporan.infaq',
        [
            'infaqs' => Infaqs::orderBy('id', 'desc')
                        ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

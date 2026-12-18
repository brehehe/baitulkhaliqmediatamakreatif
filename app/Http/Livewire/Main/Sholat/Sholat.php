<?php

namespace App\Http\Livewire\Main\Sholat;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use \Carbon\Carbon;

class Sholat extends Component
{
    public $sholat;

    public function mount()
    {
        $latitude = -7.2575;  // Surabaya
        $longitude = 112.7521;
        $method = 2;  // Islamic Society of North America (ISNA)
    
        $response = Http::get("http://api.aladhan.com/v1/timingsByCity", [
            'city' => 'Surabaya',
            'country' => 'Indonesia',
            'method' => $method,
        ]);
    
        $this->sholat = $response->json();
    }

    public function render()
    {
        return view('livewire.main.sholat.sholat')
        ->extends('layouts.main.app')
        ->section('content');
    }
}

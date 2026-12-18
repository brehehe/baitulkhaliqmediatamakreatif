<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\About;
use App\Models\Progress;
use App\Models\News;
use App\Models\Agenda;
use App\Models\Announcement;
use Livewire\Component;
use Illuminate\Support\Facades\Http;
use \Carbon\Carbon;

class Index extends Component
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
        return view('livewire.main.main.index',
        [
            'agendas'       => Agenda::orderBy('id', 'desc')
                               ->get(),
            'announcements' => Announcement::orderBy('id', 'desc')
                               ->get(),
            'news'          => News::orderBy('id', 'desc')
                               ->get(),
            'about'         => About::find(1),
            'progress'      => Progress::orderBy('id', 'desc')
                               ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

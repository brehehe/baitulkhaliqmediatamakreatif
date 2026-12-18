<?php

namespace App\Http\Livewire\Main\Galeri;

use App\Models\Gallery as Gallery;
use App\Models\DetailGallery as Details;
use Livewire\Component;

class Detail extends Component
{
    public $result;

    public function mount($slug)
    {
        $this->result = Gallery::where('slug',$slug)->first();

        if(!$this->result) abort(404);
    }

    public function render()
    {
        return view('livewire.main.galeri.detail',
        [
            'galleries' => Gallery::orderBy('id', 'desc')
                           ->get(),
            'details'   => Details::where('gallery_id',$this->result->id)
                           ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

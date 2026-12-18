<?php

namespace App\Http\Livewire\Main\Berita;

use App\Models\News;
use Livewire\Component;

class Detail extends Component
{
    public $result;

    public function mount($slug)
    {
        $this->result = News::where('slug',$slug)->first();

        if(!$this->result) abort(404);
    }

    public function render()
    {
        return view('livewire.main.berita.detail',
        [
            'news' => News::orderBy('id', 'desc')
                      ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

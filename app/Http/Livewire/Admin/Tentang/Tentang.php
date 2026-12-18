<?php

namespace App\Http\Livewire\Admin\Tentang;

use App\Models\About;
use Livewire\Component;

class Tentang extends Component
{
    public $type, $result;

    public function mount($type)
    {
        $this->type   = $type;
        $this->result = About::find(1);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.tentang.tentang')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}

<?php

namespace App\Http\Livewire\Admin\Konfigurasi;

use App\Models\About as CRUD;
use Livewire\Component;
use Illuminate\Support\Str;

class Konfigurasi extends Component
{
    public $alamat, $no_telp, $email, $maps;

    public function mount()
    {
        $result        = CRUD::find(1);
        $this->alamat  = $result->alamat;
        $this->no_telp = $result->no_telp;
        $this->email   = $result->email;
        $this->maps    = $result->maps;
    }

    public function render()
    {
        return view('livewire.admin.konfigurasi.konfigurasi')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function submit()
    {
        $this->validate([
            'alamat'  => 'required',
            'no_telp' => 'required',
            'email'   => 'required',
            'maps'    => 'required',
        ]);

        CRUD::updateOrCreate([
            'id' => 1,
        ],
        [
            'alamat'  => $this->alamat,
            'no_telp' => $this->no_telp,
            'email'   => $this->email,
            'maps'    => $this->maps,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Konfigurasi Telah Diperbarui !"
        ]);
    }
}

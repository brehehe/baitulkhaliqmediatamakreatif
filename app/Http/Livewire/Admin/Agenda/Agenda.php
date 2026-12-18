<?php

namespace App\Http\Livewire\Admin\Agenda;

use App\Models\Agenda as CRUD;
use Livewire\Component;
use Livewire\WithPagination;

class Agenda extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul, $tanggal, $waktu, $ustadz, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.agenda.agenda',
        [
            'agendas' => CRUD::search($this->search)
                         ->orderBy('id', 'desc')
                         ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function clear()
    {
        $this->reset(['data_id','judul','tanggal','waktu','ustadz']);
    }

    protected $messages = [
        'judul.required'  => 'Harap Beri Judul !',
        'waktu.required'  => 'Harap Beri Waktu !',
        'ustadz.required' => 'Harap Beri Nama Ustadz / Pemimpin !',
    ];

    public function submit()
    {
        $this->validate([
            'judul'   => 'required',
            'tanggal' => 'nullable',
            'waktu'   => 'required',
            'ustadz'  => 'required',
        ]);

        CRUD::updateOrCreate([
           'id' => $this->data_id,
        ],
        [
           'judul'   => $this->judul,
           'tanggal' => $this->tanggal,
           'waktu'   => $this->waktu,
           'ustadz'  => $this->ustadz,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Agenda Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result        = CRUD::find($id);
        $this->data_id = $result->id;
        $this->judul   = $result->judul;
        $this->tanggal = $result->tanggal;
        $this->waktu   = $result->waktu;
        $this->ustadz  = $result->ustadz;
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Agenda Telah Dihapus !"
        ]);
    }
}

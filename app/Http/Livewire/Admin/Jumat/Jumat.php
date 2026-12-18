<?php

namespace App\Http\Livewire\Admin\Jumat;

use App\Models\Jumat as CRUD;
use Livewire\Component;
use Livewire\WithPagination;

class Jumat extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $tanggal, $imam, $khatib, $muadzin, $bilal, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.jumat.jumat',
        [
            'jumats' => CRUD::search($this->search)
                        ->orderBy('id', 'desc')
                        ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function clear()
    {
        $this->reset(['data_id','tanggal','imam','khatib','muadzin','bilal','data_id']);
    }

    protected $messages = [
        'tanggal.required' => 'Harap Beri Tanggal !',
        'imam.required'    => 'Harap Beri Nama Imam !',
        'khatib.required'  => 'Harap Beri Nama Khatib !',
        'muadzin.required' => 'Harap Beri Nama Muadzin !',
        'bilal.required'   => 'Harap Beri Nama Bilal !',
    ];

    public function submit()
    {
        $this->validate([
            'tanggal' => 'nullable',
            'imam'    => 'required',
            'khatib'  => 'required',
            'muadzin' => 'required',
            'bilal'   => 'required',
        ]);

        CRUD::updateOrCreate([
           'id' => $this->data_id,
        ],
        [
           'tanggal' => $this->tanggal,
           'imam'    => $this->imam,
           'khatib'  => $this->khatib,
           'muadzin' => $this->muadzin,
           'bilal'   => $this->bilal,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Jadwal Jum'at Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = CRUD::find($id);
        $this->data_id  = $result->id;
        $this->tanggal  = $result->tanggal;
        $this->imam     = $result->imam;
        $this->khatib   = $result->khatib;
        $this->muadzin  = $result->muadzin;
        $this->bilal    = $result->bilal;
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Jadwal Jum'at Telah Dihapus !"
        ]);
    }
}

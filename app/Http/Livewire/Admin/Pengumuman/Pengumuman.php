<?php

namespace App\Http\Livewire\Admin\Pengumuman;

use App\Models\Announcement as CRUD;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Pengumuman extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul, $pesan, $data_id;

    public $perPage = 10, $search;

    public $type;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        $this->type = $type;

        if(is_numeric($this->type)) {

            $result        = CRUD::find($type);
            $this->data_id = $result->id;
            $this->judul   = $result->judul;
            $this->pesan   = $result->pesan;

        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.pengumuman.pengumuman',
        [
            'announcements' => CRUD::search($this->search)
                               ->orderBy('id', 'desc')
                               ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    protected $messages = [
        'judul.required' => 'Harap Beri Judul !',
        'pesan.required' => 'Harap Beri Pesan !',
    ];

    public function clear()
    {
        $this->reset(['data_id','judul','pesan']);
    }

    public function submit()
    {
        $this->validate([
            'judul'     => 'required',
            'pesan' => 'required',
        ]);

        CRUD::updateOrCreate([
            'id' => $this->data_id,
        ],
        [
            'slug'  => Str::slug($this->judul),
            'judul' => $this->judul,
            'pesan' => $this->pesan,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Pengumuman Telah $message !"
        ]);

        $this->clear();
        $this->changemount('data');
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Pengumuman Telah Dihapus !"
        ]);
    }
}

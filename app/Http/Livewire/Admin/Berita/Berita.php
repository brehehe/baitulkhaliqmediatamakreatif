<?php

namespace App\Http\Livewire\Admin\Berita;

use App\Models\News as CRUD;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use File;

class Berita extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul, $foto, $foto_preview, $deskripsi, $data_id;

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

            $result             = CRUD::find($type);
            $this->data_id      = $result->id;
            $this->judul        = $result->judul;
            $this->deskripsi    = $result->deskripsi;
            $this->foto_preview = $result->foto;

        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.berita.berita',
        [
            'news' => CRUD::search($this->search)
                      ->orderBy('id', 'desc')
                      ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    protected $messages = [
        'judul.required'      => 'Harap Beri Judul !',
        'foto.required'       => 'Harap Beri Foto !',
        'deskripsi.required'  => 'Harap Beri Deskripsi !',
    ];

    public function clear()
    {
        $this->reset(['data_id','judul','deskripsi','foto','foto_preview']);
    }

    public function submit()
    {
        $this->validate([
            'judul'     => 'required',
            'foto'      => !is_numeric($this->type) ? 'required|image' : 'nullable|image',
            'deskripsi' => 'required',
        ]);

        if($this->foto) $filepath = $this->foto->store('upload');

        $get_old = CRUD::find($this->data_id);

        CRUD::updateOrCreate([
            'id' => $this->data_id,
        ],
        [
            'slug'       => Str::slug($this->judul),
            'judul'      => $this->judul,
            'foto'       => $this->foto != null ? $filepath : ($get_old->foto ? $get_old->foto : null),
            'deskripsi'  => $this->deskripsi,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Berita Telah $message !"
        ]);

        $this->clear();
        $this->changemount('data');
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        File::delete(public_path('storage/'.$data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Berita Telah Dihapus !"
        ]);
    }
}

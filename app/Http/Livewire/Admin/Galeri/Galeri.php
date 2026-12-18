<?php

namespace App\Http\Livewire\Admin\Galeri;

use App\Models\Gallery as CRUD;
use App\Models\DetailGallery as Detail;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use File;

class Galeri extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul, $foto, $foto_detail, $video = [], $foto_preview, $deskripsi, $data_id;

    public $modal;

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
        return view('livewire.admin.galeri.galeri',
        [
            'galleries' => CRUD::search($this->search)
                           ->orderBy('id', 'desc')
                           ->paginate($this->perPage),
            'details'   => Detail::where('gallery_id',$this->type)
            ->get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    protected $messages = [
        'judul.required'      => 'Harap Beri Judul !',
        'foto.required'       => 'Harap Beri Foto !',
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
            'message' => "Galeri Telah $message !"
        ]);

        if($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
              
        } 
        
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        File::delete(public_path('storage/'.$data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Galeri Telah Dihapus !"
        ]);
    }

    // Detail

    public function modal($type)
    {
        $this->modal = $type;
    }

    public function detail()
    {
        if($this->modal == 'foto') {

            $this->validate([
                'foto_detail.*' => 'required|image',
            ]);

            foreach ($this->foto_detail as $photo) {
                $filepath = $photo->store('upload');

                Detail::create([
                    'gallery_id' => $this->type,
                    'foto'       => $filepath,
                ]);
            }

            $message = 'Foto';

        } elseif($this->modal == 'video') {

            $this->validate([
                'video.*' => 'required|file',
            ]);

            foreach ($this->video as $video) {
                $filepath = $video->store('upload');

                Detail::create([
                    'gallery_id' => $this->type,
                    'video'      => $filepath,
                ]);
            }

            $message = 'Video';

        }

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "$message Telah Ditambahkan !"
        ]);

        $this->reset(['foto','video']);
        $this->emit('Popup');
    }

    public function delete_detail($id)
    {
        $data = Detail::find($id);
        File::delete(public_path('storage/'.$data->foto));
        File::delete(public_path('storage/'.$data->video));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Galeri Telah Dihapus !"
        ]);
    }
}

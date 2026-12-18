<?php

namespace App\Http\Livewire\Admin\Progress;

use App\Models\Progress as CRUD;
use App\Models\DetailProgress as Detail;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use File;
use Carbon\Carbon;

class Progress extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $foto = [], $video = [], $keterangan, $created_at, $data_id;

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

            $result           = CRUD::find($type);
            $this->data_id    = $result->id;
            $this->keterangan = $result->keterangan;
            $this->created_at = Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('dddd, DD MMMM Y');

        } else {

            $this->created_at = Carbon::now()->isoFormat('dddd, DD MMMM Y');

        }
    }

    public function changemount($type)
    {
        $this->mount($type);

        if($type == 'data') $this->clear();
    }

    public function render()
    {
        return view('livewire.admin.progress.progress',
        [
            'progress' => CRUD::search($this->search)
                          ->orderBy('id', 'desc')
                          ->paginate($this->perPage),
            'details'  => Detail::where('progress_id',$this->type)
            ->get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function clear()
    {
        $this->reset(['data_id','keterangan']);
    }

    public function submit()
    {
        $this->validate([
            'keterangan' => 'nullable',
        ]);

        CRUD::updateOrCreate([
            'id' => $this->data_id,
        ],
        [
            'keterangan' => $this->keterangan,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Progress Telah $message !"
        ]);

        if($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
              
        }
        
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Progress Telah Dihapus !"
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
                'foto.*' => 'required|image',
            ]);

            foreach ($this->foto as $photo) {
                $filepath = $photo->store('upload');

                Detail::create([
                    'progress_id' => $this->type,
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
                    'progress_id' => $this->type,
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

        $this->reset(['foto']);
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
            'message' => "Foto Telah Dihapus !"
        ]);
    }
}

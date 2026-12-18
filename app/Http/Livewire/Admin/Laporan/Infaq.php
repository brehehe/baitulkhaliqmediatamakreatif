<?php

namespace App\Http\Livewire\Admin\Laporan;

use App\Models\Infaq as CRUD;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Infaq extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $infaq, $created_at, $data_id;

    public $perPage = 10, $search;

    public function mount()
    {
        $this->created_at = Carbon::now()->isoFormat('dddd, DD MMMM Y');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.laporan.infaq',
        [
            'infaqs' => CRUD::search($this->search)
                        ->orderBy('id', 'desc')
                        ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function clear()
    {
        $this->reset(['data_id','infaq','created_at']);
    }

    protected $messages = [
        'infaq.required' => 'Harap Beri Nilai Infaq !',
    ];

    public function submit()
    {
        $this->validate([
            'infaq'   => 'required',
        ]);

        $infaq = Str::replace(array('Rp',' ','.'),'', $this->infaq);

        CRUD::updateOrCreate([
           'id' => $this->data_id,
        ],
        [
           'infaq'   => $infaq,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Laporan Infaq Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result           = CRUD::find($id);
        $this->data_id    = $result->id;
        $this->infaq      = 'Rp. '.number_format($result->infaq,0,',','.');
        $this->created_at = Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('dddd, DD MMMM Y');
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Laporan Infaq Telah Dihapus !"
        ]);
    }
}

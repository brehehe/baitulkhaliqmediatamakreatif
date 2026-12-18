<?php

namespace App\Http\Livewire\Main\Galeri;

use App\Models\Gallery as Gallery;
use Livewire\Component;
use Livewire\WithPagination;

class Galeri extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $perPage = 9, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.main.galeri.galeri',
        [
            'galleries' => Gallery::search($this->search)
                           ->orderBy('id', 'desc')
                           ->paginate($this->perPage),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

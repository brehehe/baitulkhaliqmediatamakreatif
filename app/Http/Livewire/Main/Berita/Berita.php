<?php

namespace App\Http\Livewire\Main\Berita;

use App\Models\News;
use Livewire\Component;
use Livewire\WithPagination;

class Berita extends Component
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
        return view('livewire.main.berita.berita',
        [
            'news' => News::search($this->search)
                      ->orderBy('id', 'desc')
                      ->paginate($this->perPage),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

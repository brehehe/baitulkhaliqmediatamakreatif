<?php

namespace App\Http\Livewire\Main\Pengumuman;

use App\Models\Announcement;
use Livewire\Component;
use Livewire\WithPagination;

class Pengumuman extends Component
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
        return view('livewire.main.pengumuman.pengumuman',
        [
            'announcements' => Announcement::search($this->search)
                               ->orderBy('id', 'desc')
                               ->paginate($this->perPage),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }
}

<?php

namespace App\Http\Livewire\Admin\Dashboard;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard.dashboard',
        [
            // 'crud' => CRUD::search($this->search)
            //           ->orderBy('id', 'desc')
            //           ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}

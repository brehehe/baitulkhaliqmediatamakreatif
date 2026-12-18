<?php

namespace App\Http\Livewire\Admin\Tentang;

use App\Models\About;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $type, $result, $deskripsi, $masjid, $preview_masjid, $preview_icon, $makna_logo, $icon;

    public function mount($type)
    {
        $this->type = $type;
        $this->result = About::find(1);

        if($this->result) {

            if($this->type == 'profil') {

                $this->preview_masjid = $this->result->masjid;
                $this->deskripsi      = $this->result->deskripsi;

            } elseif($this->type == 'logo') {

                $this->preview_icon = $this->result->icon;
                $this->makna_logo   = $this->result->makna_logo;

            }

        }
    }

    public function changemount($type)
    {
        return redirect("/admin/about/$type");
    }

    public function render()
    {
        return view('livewire.admin.tentang.edit')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function submit()
    {
        $this->validate([
            'masjid'     => 'nullable|image',
            'icon'       => 'nullable|image',
            'makna_logo' => 'nullable',
            'deskripsi'  => 'nullable',
        ]);

        if($this->masjid) $filepath_1 = $this->masjid->store('upload');
        if($this->icon)   $filepath_2 = $this->icon->store('upload');

        About::updateOrCreate([
           'id' => 1,
        ],
        [
           'makna_logo' => $this->makna_logo != null ? $this->makna_logo : ($this->result != null ? $this->result->makna_logo : null),
           'deskripsi'  => $this->deskripsi != null ? $this->deskripsi : ($this->result != null ? $this->result->deskripsi : null),
           'masjid'     => $this->masjid != null ? $filepath_1 : ($this->result != null ? $this->result->masjid : null),
           'icon'       => $this->icon != null ? $filepath_2 : ($this->result != null ? $this->result->icon : null),
        ]);

        session()->flash('message', 'Data Telah Diperbarui.');
        session()->flash('color', 'success');

        return redirect()->to("/admin/about/$this->type");
    }
}

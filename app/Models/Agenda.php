<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('judul', 'like', '%'.$query.'%')
        ->orWhere('tanggal', 'like', '%'.$query.'%')
        ->orWhere('waktu', 'like', '%'.$query.'%')
        ->orWhere('ustadz', 'like', '%'.$query.'%');
    }
}

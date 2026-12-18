<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama', 'like', '%'.$query.'%')
        ->orWhere('alamat', 'like', '%'.$query.'%')
        ->orWhere('uang', 'like', '%'.$query.'%')
        ->orWhere('material', 'like', '%'.$query.'%')
        ->orWhere('keterangan', 'like', '%'.$query.'%');
    }
}

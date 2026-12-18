<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('judul', 'like', '%'.$query.'%')
        ->orWhere('deskripsi', 'like', '%'.$query.'%');
    }
}

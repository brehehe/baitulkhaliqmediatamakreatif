<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jumat extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('tanggal', 'like', '%'.$query.'%')
        ->orWhere('imam', 'like', '%'.$query.'%')
        ->orWhere('khatib', 'like', '%'.$query.'%')
        ->orWhere('muadzin', 'like', '%'.$query.'%')
        ->orWhere('bilal', 'like', '%'.$query.'%');
    }
}

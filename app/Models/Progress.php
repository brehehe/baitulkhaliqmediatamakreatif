<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('created_at', 'like', '%'.$query.'%')
        ->orWhere('keterangan', 'like', '%'.$query.'%');
    }

    public function details()
    {
        return $this->hasMany(DetailProgress::class);
    }
}

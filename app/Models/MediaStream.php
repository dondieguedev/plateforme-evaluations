<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaStream extends Model
{
    use HasFactory;

    protected $fillable = ['participation_id', 'type', 'path', 'mime', 'size'];

    public function participation()
    {
        return $this->belongsTo(Participation::class);
    }
}

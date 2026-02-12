<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Playstation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_ps';

    protected $fillable = [
        'tipe',
        'hargaPerJam',
        'status',
    ];

    // relasi
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}

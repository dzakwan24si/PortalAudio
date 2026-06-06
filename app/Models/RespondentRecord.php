<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RespondentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_responden',
        'pekerjaan',
        'waktu_rekam',
        'skor_fatigue',
        'label_fatigue',
        'file_audio',
    ];
}
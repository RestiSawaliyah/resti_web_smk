<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ekstrakulikuler extends Model
{
    use HasFactory;

    protected $fillable =[
       'gambar',
       'judul',
       'isi',
    ];
}

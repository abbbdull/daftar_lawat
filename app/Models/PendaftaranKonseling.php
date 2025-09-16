<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranKonseling extends Model
{
    protected $table = 'tbl_biodata';

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'no_hp',
        'tempat_lahir',
        'tanggal_lahir',
        'umur',              // <-- sudah fix
        'jenis_kelamin',
        'nrp',
        'nama_ortu',
        'pekerjaan_ortu',
        'user_id',
    ];
}

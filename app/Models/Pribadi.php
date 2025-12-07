<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pribadi extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'pribadis';

    // Primary key
    protected $primaryKey = 'id_pribadi';

    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nik',
        'nama_mahasiswa',
        'tempat_lahir',
        'tanggal_lahir'
    ];

    // Tambahan penting agar route resource memakai id_pribadi
    public function getRouteKeyName()
    {
        return 'id_pribadi';
    }
}

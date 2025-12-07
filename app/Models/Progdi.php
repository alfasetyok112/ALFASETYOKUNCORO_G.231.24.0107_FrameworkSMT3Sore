<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progdi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_progdi'; // <— tambahkan ini

    public $incrementing = true;        // jika id_progdi = AUTO_INCREMENT
    protected $keyType = 'int';         // tipe kolom integer

    protected $fillable = ['nm_fakultas', 'nm_progdi'];
}

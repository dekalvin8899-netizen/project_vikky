<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Karyawan extends Model
{
    //
    use HasFactory;
    
    protected $table = 'karyawan';

    protected $primaryKey = 'id';

    protected $fillable = ['nik','nama','jk','asal','tgl_lahir','alamat'];

    //relasi
    public function user(): HasOne
    {
        return $this->hasOne(User::class,'id_karyawan','id');
    }
}

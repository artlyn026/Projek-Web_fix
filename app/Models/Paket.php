<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;
    protected $primaryKey = 'paket_id';
    protected $fillable = [
        'kode_paket','jenis_paket','tanggal_input','alamat_tujuan',
        'status','karyawan_id','admin_id'
    ];

    public function karyawan(){
        return $this->belongsTo(User::class, 'karyawan_id');
    }

    public function admin(){
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function perubahan(){
        return $this->hasMany(Perubahan::class, 'paket_id');
    }
}

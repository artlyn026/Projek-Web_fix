<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perubahan extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'log_id';

    protected $fillable = ['paket_id','user_id','aksi','waktu','keterangan'];

    public function paket(){
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}

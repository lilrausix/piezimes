<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ierice extends Model
{
    protected $table = 'ierices';
    public $timestamps = false;
    protected $fillable = ['lietotajs_id', 'ierices_nosaukums', 'pedeja_sinhronizacija'];
}

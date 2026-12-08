<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Lietotajs extends Model
{
    protected $table = 'lietotaji';
    public $timestamps = false;
    protected $fillable = ['vards', 'epasts'];
}

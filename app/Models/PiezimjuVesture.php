<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PiezimjuVesture extends Model
{
    protected $table = 'piezimju_vesture';
    public $timestamps = false;
    protected $fillable = ['piezime_id', 'ierice_id', 'vecais_virsraksts', 'vecais_teksts', 'versija', 'saglabasanas_laiks'];

    public function ierice() {
        return $this->belongsTo(Ierice::class, 'ierice_id');
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Piezime extends Model
{
    protected $table = 'piezimes';
    public $timestamps = false;
    protected $fillable = ['lietotajs_id', 'ierice_id', 'virsraksts', 'teksts', 'versija', 'ir_dzesta', 'labosanas_laiks'];

    public function ierice() {
        return $this->belongsTo(Ierice::class, 'ierice_id');
    }

    public function vesture() {
        return $this->hasMany(PiezimjuVesture::class, 'piezime_id')->orderBy('versija', 'asc');
    }
}

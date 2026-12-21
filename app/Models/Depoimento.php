<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Depoimento extends Model
{
    protected $table = 'depoimentos';
    protected $fillable = ['nome', 'empresa', 'cargo', 'texto'];
    protected $casts = ['aprovado' => 'boolean'];
}

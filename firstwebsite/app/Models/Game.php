<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'games'; // Nombre exacto de la tabla en tu DB

    protected $fillable = [
        'name',
        'description',
        'image',
        'fk_award_category' // <- tu foreign key
    ];

    // Relación con la categoría
    public function awardCategory()
    {
        return $this->belongsTo(AwardCategory::class, 'fk_award_category');
    }


    public function awardPoints()
    {
        return $this->hasOne(AwardPoint::class, 'game_id');
    }

}

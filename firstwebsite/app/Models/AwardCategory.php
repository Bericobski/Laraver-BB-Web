<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AwardCategory extends Model
{
    protected $table = 'award_categories';

    protected $fillable = ['category'];

    public function games()
    {
        return $this->hasMany(Game::class, 'fk_award_category', 'id_category');
    }
}

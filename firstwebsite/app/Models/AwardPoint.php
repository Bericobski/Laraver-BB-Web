<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AwardPoint extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'award_points';


    protected $fillable = ['points', 'points_game_id', 'points_category_id'];
}

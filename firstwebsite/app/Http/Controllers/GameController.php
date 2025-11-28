<?php

namespace App\Http\Controllers;

use App\Models\AwardPoint;
use App\Models\AwardCategory;
use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        // Traer categorías con sus juegos asociados
        $categories = AwardCategory::with('games')->get();

        return view('games.index', compact('categories'));
    }




    public function show_detail($id)
    {
        // Find the game by its ID
        $game = Game::findOrFail($id);


        // Fetch the points for that game and category
        $awardPoint = AwardPoint::where('points_game_id', $id)
                                ->where('points_category_id', $game->fk_award_category)
                                ->first();

        $points = $awardPoint ? $awardPoint->points : null;

        // Pass it to the view
        return view('games.detail', compact('game', 'points'));
    }


    public function showPoints($gameId, $categoryId)
    {
        // Get the game info (optional, if you already do this)
        $game = Game::findOrFail($gameId);

        // Fetch the points for that game and category
        $awardPoint = AwardPoint::where('points_game_id', $gameId)
                                ->where('points_category_id', $categoryId)
                                ->first();

        // Pass both the game and the points to the view
        return view('games.detail', [
            'game' => $game,
            'points' => $awardPoint ? $awardPoint->points : null
        ]);
    }

}

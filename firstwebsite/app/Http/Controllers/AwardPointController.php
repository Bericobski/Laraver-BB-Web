<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AwardPoint;

class AwardPointController extends Controller
{
    /*public function vote(int $game_id, int $category_id)
    Increment the points for a given game and category.
     *
     * @param int $game_id The ID of the game.
     * @param int $category_id The ID of the category.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function vote($game_id, $category_id)
    {
        // Find or create the record
        $award = AwardPoint::firstOrCreate(
            [
                'points_game_id' => $game_id,
                'points_category_id' => $category_id,
            ],
            [
                'points' => 0,
            ]
        );

        // Increment points within a transaction to prevent race conditions
        \DB::transaction(function () use ($award) {
            $award->refresh(); // Ensure latest data
            $award->increment('points');
        });

        // Optional: redirect back with a message
        return back()->with('success', 'You voted for this game!');
    }


    public function showPoints($gameId, $categoryId)
    {
        // Find the specific row based on the IDs
        $awardPoint = AwardPoint::where('points_game_id', $gameId)
                                ->where('points_category_id', $categoryId)
                                ->first();

        // If not found, handle the case
        if (!$awardPoint) {
            return view('points-view', ['points' => null]);
        }

        // Pass the points value to the view
        return view('points-view', ['points' => $awardPoint->points]);
    }
}

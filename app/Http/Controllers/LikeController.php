<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Toggle like on a tweet.
     */
    public function toggle(Tweet $tweet)
    {
        $user = Auth::user();

        if ($tweet->isLikedBy($user)) {
            // Unlike
            $tweet->likes()->where('user_id', $user->id)->delete();
            $message = 'Tweet unliked';
        } else {
            // Like
            $tweet->likes()->create([
                'user_id' => $user->id,
            ]);
            $message = 'Tweet liked';
        }

        return redirect()->back()->with('success', $message);
    }
}

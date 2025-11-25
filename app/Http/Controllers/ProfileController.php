<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show(User $user)
    {
        $tweets = $user->tweets()
            ->with('likes')
            ->latest()
            ->get();

        $totalLikesReceived = $user->total_likes_received;

        return view('profile.show', compact('user', 'tweets', 'totalLikesReceived'));
    }
}

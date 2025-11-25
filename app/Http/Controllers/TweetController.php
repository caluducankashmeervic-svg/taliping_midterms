<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    /**
     * Display a listing of tweets.
     */
    public function index()
    {
        $tweets = Tweet::with('user', 'likes')
            ->latest()
            ->get();

        return view('tweets.index', compact('tweets'));
    }

    /**
     * Store a newly created tweet.
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:280',
        ]);

        $tweet = Auth::user()->tweets()->create([
            'content' => $request->content,
        ]);

        return redirect()->route('tweets.index')->with('success', 'Tweet posted successfully!');
    }

    /**
     * Show the form for editing the specified tweet.
     */
    public function edit(Tweet $tweet)
    {
        $this->authorize('update', $tweet);

        return view('tweets.edit', compact('tweet'));
    }

    /**
     * Update the specified tweet.
     */
    public function update(Request $request, Tweet $tweet)
    {
        $this->authorize('update', $tweet);

        $request->validate([
            'content' => 'required|string|max:280',
        ]);

        $tweet->update([
            'content' => $request->content,
            'edited_at' => now(),
        ]);

        return redirect()->route('tweets.index')->with('success', 'Tweet updated successfully!');
    }

    /**
     * Remove the specified tweet.
     */
    public function destroy(Tweet $tweet)
    {
        $this->authorize('delete', $tweet);

        $tweet->delete();

        return redirect()->route('tweets.index')->with('success', 'Tweet deleted successfully!');
    }
}

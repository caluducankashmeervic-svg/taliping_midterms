@extends('layouts.app')

@section('title', $user->name . "'s Profile")

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <!-- Profile Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-start">
            <div class="w-24 h-24 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-4xl mr-6">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="text-gray-600">{{ $user->email }}</p>
                <p class="text-gray-500 text-sm mt-2">
                    <i class="fa-solid fa-calendar"></i> 
                    Joined {{ $user->created_at->format('F Y') }}
                </p>
                
                <div class="flex space-x-6 mt-4">
                    <div>
                        <span class="font-bold text-xl">{{ $tweets->count() }}</span>
                        <span class="text-gray-600">Tweets</span>
                    </div>
                    <div>
                        <span class="font-bold text-xl">{{ $totalLikesReceived }}</span>
                        <span class="text-gray-600">Likes Received</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User's Tweets -->
    <div class="space-y-4">
        <h2 class="text-2xl font-bold mb-4">Tweets by {{ $user->name }}</h2>
        
        @forelse($tweets as $tweet)
            <div class="bg-white rounded-lg shadow-md p-6">
                <!-- Tweet Header -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-xl mr-3">
                            {{ strtoupper(substr($tweet->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">{{ $tweet->user->name }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $tweet->created_at->diffForHumans() }}
                                @if($tweet->edited_at)
                                    <span class="text-gray-500"> · (edited)</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    @auth
                    @if(auth()->id() === $tweet->user_id)
                        <div class="flex space-x-2">
                            <a href="{{ route('tweets.edit', $tweet) }}" 
                                class="text-blue-500 hover:text-blue-700">
                                <i class="fa-solid fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('tweets.destroy', $tweet) }}" 
                                onsubmit="return confirm('Are you sure you want to delete this tweet?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                    @endauth
                </div>

                <!-- Tweet Content -->
                <p class="text-gray-800 mb-4 whitespace-pre-wrap">{{ $tweet->content }}</p>

                <!-- Tweet Actions -->
                <div class="flex items-center space-x-6 text-gray-600">
                    @auth
                    <form method="POST" action="{{ route('tweets.like', $tweet) }}">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 hover:text-red-500">
                            <i class="fa-{{ $tweet->isLikedBy(auth()->user()) ? 'solid' : 'regular' }} fa-heart 
                                {{ $tweet->isLikedBy(auth()->user()) ? 'text-red-500' : '' }}"></i>
                            <span>{{ $tweet->likes->count() }}</span>
                        </button>
                    </form>
                    @else
                    <div class="flex items-center space-x-2">
                        <i class="fa-regular fa-heart"></i>
                        <span>{{ $tweet->likes->count() }}</span>
                    </div>
                    @endauth
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fa-solid fa-comment-slash text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 text-lg">{{ $user->name }} hasn't posted any tweets yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

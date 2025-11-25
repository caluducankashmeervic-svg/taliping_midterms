@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    @auth
    <!-- Tweet Creation Form -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">What's happening?</h3>
        <form method="POST" action="{{ route('tweets.store') }}" id="tweetForm">
            @csrf
            <textarea name="content" id="tweetContent" rows="3" maxlength="280" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 resize-none"
                placeholder="Share your thoughts..."></textarea>
            
            <div class="flex justify-between items-center mt-3">
                <span id="charCount" class="text-sm text-gray-600">0 / 280</span>
                <button type="submit" 
                    class="bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 font-bold">
                    Tweet
                </button>
            </div>
        </form>
    </div>
    @endauth

    @guest
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6 text-center">
        <h3 class="text-xl font-bold text-blue-900 mb-2">Welcome to Twitter Clone!</h3>
        <p class="text-blue-700 mb-4">Join the conversation and share your thoughts with the world.</p>
        <div class="space-x-4">
            <a href="{{ route('register') }}" class="bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 font-bold inline-block">
                Sign Up
            </a>
            <a href="{{ route('login') }}" class="bg-white text-blue-500 border border-blue-500 px-6 py-2 rounded-full hover:bg-blue-50 font-bold inline-block">
                Login
            </a>
        </div>
    </div>
    @endguest

    <!-- Tweets Feed -->
    <div class="space-y-4">
        <h2 class="text-2xl font-bold mb-4">Latest Tweets</h2>
        
        @forelse($tweets as $tweet)
            <div class="bg-white rounded-lg shadow-md p-6">
                <!-- Tweet Header -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-xl mr-3">
                            {{ strtoupper(substr($tweet->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <a href="{{ route('profile.show', $tweet->user) }}" class="font-bold text-gray-900 hover:text-blue-500">
                                {{ $tweet->user->name }}
                            </a>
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
                <p class="text-gray-600 text-lg">No tweets yet. Be the first to share something!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Character counter for tweet form
    const tweetContent = document.getElementById('tweetContent');
    const charCount = document.getElementById('charCount');
    
    if (tweetContent && charCount) {
        tweetContent.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length + ' / 280';
            
            if (length > 280) {
                charCount.classList.add('text-red-500');
            } else if (length > 260) {
                charCount.classList.add('text-orange-500');
                charCount.classList.remove('text-red-500');
            } else {
                charCount.classList.remove('text-orange-500', 'text-red-500');
            }
        });
    }
</script>
@endsection

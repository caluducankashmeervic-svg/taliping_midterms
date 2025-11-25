@extends('layouts.app')

@section('title', 'Edit Tweet')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6">Edit Tweet</h2>
        
        <form method="POST" action="{{ route('tweets.update', $tweet) }}" id="editTweetForm">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <textarea name="content" id="editTweetContent" rows="4" maxlength="280" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 resize-none">{{ old('content', $tweet->content) }}</textarea>
                
                <div class="flex justify-between items-center mt-3">
                    <span id="editCharCount" class="text-sm text-gray-600">{{ strlen($tweet->content) }} / 280</span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('tweets.index') }}" 
                    class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100">
                    Cancel
                </a>
                <button type="submit" 
                    class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 font-bold">
                    Update Tweet
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Character counter for edit form
    const editTweetContent = document.getElementById('editTweetContent');
    const editCharCount = document.getElementById('editCharCount');
    
    if (editTweetContent && editCharCount) {
        editTweetContent.addEventListener('input', function() {
            const length = this.value.length;
            editCharCount.textContent = length + ' / 280';
            
            if (length > 280) {
                editCharCount.classList.add('text-red-500');
            } else if (length > 260) {
                editCharCount.classList.add('text-orange-500');
                editCharCount.classList.remove('text-red-500');
            } else {
                editCharCount.classList.remove('text-orange-500', 'text-red-500');
            }
        });
    }
</script>
@endsection

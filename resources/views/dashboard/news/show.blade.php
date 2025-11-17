@extends('dashboard.layouts.main')

@section('container')
<div class="p-4 sm:ml-64">
    <div class="p-6 bg-white/90 backdrop-blur-md rounded-lg shadow-sm border border-gray-100 mt-16">
        <!-- Action Buttons -->
        <div class="flex justify-between items-center mb-6">
            <div class="flex space-x-2">
                <a href="{{ route('news.index') }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="-ml-0.5 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to News
                </a>
                <a href="{{ route('news.edit', $news->slug) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                    <svg class="-ml-0.5 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
                <form action="{{ route('news.destroy', $news->slug) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this news?')" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="-ml-0.5 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- News Content -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $news->title }}</h1>
            
            @if($news->image)
            <div class="mb-6 rounded-lg overflow-hidden">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-auto max-h-96 object-cover">
            </div>
            @endif

            <article class="prose max-w-none text-gray-700">
                {!! $news->body !!}
            </article>
            
            <div class="mt-8 pt-6 border-t border-gray-100 text-sm text-gray-500">
                <p>Last updated: {{ $news->updated_at->format('F j, Y') }}</p>
            </div>
        </div>
    </div>
</div>

<style>
    .prose {
        line-height: 1.75;
    }
    .prose p {
        margin-bottom: 1.25em;
    }
    .prose h2 {
        font-size: 1.5em;
        margin-top: 1.5em;
        margin-bottom: 0.75em;
        font-weight: 600;
        color: #1a202c;
    }
    .prose h3 {
        font-size: 1.25em;
        margin-top: 1.25em;
        margin-bottom: 0.75em;
        font-weight: 600;
        color: #1a202c;
    }
    .prose a {
        color: #3b82f6;
        text-decoration: none;
    }
    .prose a:hover {
        text-decoration: underline;
    }
    .prose ul, .prose ol {
        margin-bottom: 1.25em;
        padding-left: 1.5em;
    }
    .prose li {
        margin-bottom: 0.5em;
    }
</style>

@endsection
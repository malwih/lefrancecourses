@extends('layouts.main')

@section('container')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-500 to-blue-700 text-white py-20 overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">{{ $news->title }}</h1>
            <div class="flex items-center justify-center space-x-4">
                <span class="text-blue-100">{{ $news->created_at->format('F d, Y') }}</span>
                <span class="w-1 h-1 bg-blue-300 rounded-full"></span>
                <span class="text-blue-100">{{ $news->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
    <div class="absolute -bottom-8 -right-8 w-64 h-64 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
    <div class="absolute -top-8 -left-8 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-20 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
</section>

<!-- Article Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <article class="prose prose-lg max-w-none">
            @if($news->image)
                <div class="mb-10 rounded-xl overflow-hidden shadow-xl">
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-auto object-cover">
                </div>
            @else
                <div class="mb-10 rounded-xl overflow-hidden shadow-xl">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="{{ $news->title }}" class="w-full h-auto object-cover">
                </div>
            @endif
            
            <div class="prose prose-blue max-w-none">
                {!! $news->body !!}
            </div>
        </article>

        <div class="mt-12 flex justify-between items-center border-t border-gray-200 pt-8">
            <a href="/news" class="btn-3d bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-300 transform hover:scale-105 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to News
            </a>
            <div class="flex space-x-4">
                <span class="text-gray-600">Share:</span>
                <a href="#" class="text-blue-600 hover:text-blue-800">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-blue-400 hover:text-blue-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                    </svg>
                </a>
                <a href="#" class="text-red-500 hover:text-red-700">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Related News Section -->
@if(isset($relatedNews) && $relatedNews->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">You Might Also Like</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedNews as $related)
                @if($related->id !== $news->id)
                <div class="bg-white rounded-xl overflow-hidden shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                    <div class="relative overflow-hidden h-48">
                        <a href="/news/{{ $related->slug }}">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @else
                                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="{{ $related->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @endif
                        </a>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $related->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($related->excerpt, 100) }}</p>
                        <a href="/news/{{ $related->slug }}" class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                            Read more
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

@push('styles')
<style>
    .btn-3d {
        position: relative;
        transition: all 0.3s ease;
        transform-style: preserve-3d;
        box-shadow: 0 4px 0 0 #1e40af, 0 6px 10px rgba(0, 0, 0, 0.15);
    }
    
    .btn-3d:hover {
        transform: translateY(2px);
        box-shadow: 0 2px 0 0 #1e40af, 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    
    .btn-3d:active {
        transform: translateY(4px);
        box-shadow: 0 1px 0 0 #1e40af;
    }
    
    .prose {
        color: #374151;
        line-height: 1.75;
    }
    
    .prose h2 {
        color: #1e40af;
        font-weight: 700;
        font-size: 1.5rem;
        margin-top: 2em;
        margin-bottom: 1em;
    }
    
    .prose p {
        margin-top: 1.25em;
        margin-bottom: 1.25em;
    }
    
    .prose a {
        color: #1d4ed8;
        text-decoration: none;
        font-weight: 500;
    }
    
    .prose a:hover {
        text-decoration: underline;
    }
    
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
@endpush

@push('scripts')
<script>
    // Add any custom JavaScript here if needed
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    });
</script>
@endpush
@endsection
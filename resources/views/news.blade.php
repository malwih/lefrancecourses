@extends('layouts.main')

@section('container')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-500 to-blue-700 text-white py-20 overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">Latest <span class="text-yellow-300">News & Updates</span></h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">Stay updated with the latest news, events, and announcements from Le France Courses.</p>
        </div>
    </div>
    <div class="absolute -bottom-8 -right-8 w-64 h-64 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
    <div class="absolute -top-8 -left-8 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-20 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
</section>

<!-- News Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($news as $n)
            <div class="bg-white rounded-xl overflow-hidden shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                <div class="relative overflow-hidden h-48">
                    @if ($n->image)
                        <a href="/news/{{ $n->slug }}">
                            @if(file_exists(public_path('storage/' . $n->image)))
                                <img src="{{ asset('storage/' . $n->image) }}" alt="{{ $n->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @elseif(file_exists(storage_path('app/public/' . $n->image)))
                                <img src="{{ asset('storage/' . $n->image) }}" alt="{{ $n->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @else
                                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="{{ $n->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @endif
                        </a>
                    @else
                        <a href="/news/{{ $n->slug }}">
                            <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="{{ $n->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        </a>
                    @endif
                    <span class="absolute top-4 right-4 bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $n->created_at->diffForHumans() }}
                    </span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $n->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $n->excerpt }}</p>
                    <a href="/news/{{ $n->slug }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-300 transform hover:scale-105">
                        Read More
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Stay Updated With Our Latest News</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">Subscribe to our newsletter to get the latest updates, course information, and learning tips.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4 max-w-2xl mx-auto">
            <input type="email" placeholder="Enter your email" class="px-6 py-3 rounded-lg w-full text-gray-800 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            <button class="btn-3d bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold py-3 px-8 rounded-lg transition-all duration-300 transform hover:scale-105">
                Subscribe
            </button>
        </div>
    </div>
</section>

@push('styles')
<style>
    .course-card {
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }
    
    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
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
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-float { animation: float 3s ease-in-out infinite; }
    .animate-fadeInUp { animation: fadeInUp 0.6s ease-out forwards; }
    .animate-delay-100 { animation-delay: 0.1s; }
    .animate-delay-200 { animation-delay: 0.2s; }
    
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
@endsection
@extends('dashboard.layouts.main')

@section('container')
<div class="p-4 sm:ml-64">
    <div class="p-6 bg-white/90 backdrop-blur-md rounded-lg shadow-sm border border-gray-100 mt-16">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
            <a href="/dashboard" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Success Message -->
        @if(session()->has('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        <!-- Profile Card -->
        <div class="bg-white p-6 rounded-lg border border-gray-100">
            <div class="space-y-6">
                <!-- Profile Info -->
                <div class="flex items-center space-x-6">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-3xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">{{ $user->name }}</h2>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Username</h3>
                            <p class="mt-1 text-gray-900">{{ $user->username }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Email Address</h3>
                            <p class="mt-1 text-gray-900">{{ $user->email }}</p>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Member Since</h3>
                            <p class="mt-1 text-gray-900">{{ $user->created_at->format('F j, Y') }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Courses Enrolled</h3>
                            @forelse ($user->courses as $course)
                                <span class="inline-block bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded-full mt-1 mr-1">
                                    {{ $course->title }}
                                </span>
                            @empty
                                <p class="mt-1 text-gray-500">No courses enrolled yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-6 border-t border-gray-100">
                    <a href="{{ route('editprofile.edit') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>
        @endsection
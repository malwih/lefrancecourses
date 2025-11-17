@extends('dashboard.layouts.main')

@section('container')
<div class="p-4 sm:ml-64">
    <div class="p-6 bg-white/90 backdrop-blur-md rounded-lg shadow-sm border border-gray-100 mt-16">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    @if(isset($selectedCourse))
                        Enroll in {{ $selectedCourse->title }}
                    @else
                        Add New Course
                    @endif
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    @if(isset($selectedCourse))
                        Complete the form to enroll in this course
                    @else
                        Select a course to enroll in
                    @endif
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Dashboard
            </a>
        </div>

        @if(session()->has('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
        @endif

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

        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <div>
                    @foreach($errors->all() as $error)
                    <p class="font-medium">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white p-6 rounded-lg border border-gray-200">
            <form method="post" action="{{ route('enroll.course.store') }}" class="space-y-6">
                @csrf

                @if(isset($selectedCourse))
                    <!-- Hidden input for course_id when course is pre-selected -->
                    <input type="hidden" name="course_id" value="{{ $selectedCourse->id }}">
                    
                    <!-- Course Display (readonly) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Selected Course</label>
                        <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                            <h3 class="font-medium text-gray-900">{{ $selectedCourse->title }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $selectedCourse->excerpt }}</p>
                        </div>
                    </div>

                    <!-- Hidden inputs for required fields to pass validation -->
                    <input type="hidden" name="title" value="{{ $selectedCourse->title }}">
                    <input type="hidden" name="slug" value="{{ $selectedCourse->slug }}">
                    <input type="hidden" name="term" value="{{ $selectedCourse->term }}">
                    <input type="hidden" name="link_payment" value="{{ $selectedCourse->link_payment }}">
                    <input type="hidden" name="body" value="{{ $selectedCourse->body }}">
                @else
                    <!-- Course Selection Dropdown -->
                    <div>
                        <label for="course" class="block text-sm font-medium text-gray-700 mb-1">Select Course <span class="text-red-500">*</span></label>
                        <select name="course_id" id="course" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('course_id') border-red-500 @enderror" required>
                            <option value="">-- Select a Course --</option>
                            @foreach ($courses as $course)
                            <option value="{{ $course->id }}" data-schedule="{{ $course->schedule }}" data-price="{{ $course->price }}" data-title="{{ $course->title }}" data-slug="{{ $course->slug }}" data-term="{{ $course->term }}" data-link-payment="{{ $course->link_payment }}" data-body="{{ $course->body }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                            @endforeach
                        </select>
                        @error('course_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <!-- Hidden inputs for required fields to pass validation -->
                        <input type="hidden" name="title" id="course_title">
                        <input type="hidden" name="slug" id="course_slug">
                        <input type="hidden" name="term" id="course_term">
                        <input type="hidden" name="link_payment" id="course_link_payment">
                        <input type="hidden" name="body" id="course_body">
                    </div>
                @endif

                <!-- Schedule (Auto-filled) -->
                <div>
                    <label for="schedule" class="block text-sm font-medium text-gray-700 mb-1">Schedule</label>
                    <input type="text" id="schedule" name="schedule" value="{{ $selectedCourse->schedule ?? '' }}" readonly class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-md shadow-sm text-gray-600">
                </div>

                <!-- Price (Auto-filled) -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">Rp</span>
                        </div>
                        <input type="text" id="price" name="price" value="{{ isset($selectedCourse->price) ? number_format((float)$selectedCourse->price, 0, ',', '.') : '' }}" readonly class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md bg-gray-50 text-gray-600">
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-6 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Enroll in Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(!isset($selectedCourse))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const courseSelect = document.getElementById('course');
    const scheduleInput = document.getElementById('schedule');
    const priceInput = document.getElementById('price');

    function formatRupiah(angka) {
        if (!angka) return '';
        
        // Remove non-numeric characters
        var number_string = angka.toString().replace(/[^\d]/g, '');
        
        // Convert to number
        var number = parseInt(number_string);
        
        // Check if it's a valid number
        if (isNaN(number)) return '';
        
        // Format with thousand separators
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updateCourseDetails() {
        const selectedOption = courseSelect.options[courseSelect.selectedIndex];
        const selectedSchedule = selectedOption.getAttribute('data-schedule');
        let selectedPrice = selectedOption.getAttribute('data-price');
        
        // Update schedule
        scheduleInput.value = selectedSchedule || '';
        
        // Update price
        if (selectedPrice) {
            // Remove any existing formatting
            selectedPrice = selectedPrice.toString().replace(/\./g, '');
            priceInput.value = formatRupiah(selectedPrice);
        } else {
            priceInput.value = '';
        }
    }

    // Initialize with any previously selected course
    if (courseSelect.value) {
        updateCourseDetails();
    }

    // Update on change
    courseSelect.addEventListener('change', updateCourseDetails);
});
</script>
@endif
@endsection
@extends('dashboard.layouts.main')

@section('container')
<div class="p-4 sm:ml-64">
    <div class="p-6 bg-white/90 backdrop-blur-md rounded-lg shadow-sm border border-gray-100 mt-16">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Edit Course</h1>
            <a href="{{ route('courses.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Back to Courses
            </a>
        </div>

        <form method="post" action="{{ route('courses.update', $course->slug) }}" enctype="multipart/form-data" class="space-y-6">
            @method('put')
            @csrf
            
            <div class="bg-white p-6 rounded-lg border border-gray-100">
                <div class="space-y-6">
                    <!-- Course Details -->
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Course Title <span class="text-red-500">*</span></label>
                            <input type="text" id="title" name="title" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror" 
                                   required autofocus value="{{ old('title', $course->title) }}">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                            <input type="text" id="slug" name="slug" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('slug') border-red-500 @enderror" 
                                   required value="{{ old('slug', $course->slug) }}">
                            @error('slug')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Term -->
                        <div>
                            <label for="term" class="block text-sm font-medium text-gray-700 mb-1">Term <span class="text-red-500">*</span></label>
                            <input type="text" id="term" name="term" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('term') border-red-500 @enderror" 
                                   required value="{{ old('term', $course->term) }}">
                            @error('term')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price <span class="text-red-500">*</span></label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="text" id="price" name="price" 
                                       class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md @error('price') border-red-500 @enderror" 
                                       placeholder="0.00" 
                                       value="{{ old('price', $course->price) }}">
                            </div>
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Schedule -->
                        <div>
                            <label for="schedule" class="block text-sm font-medium text-gray-700 mb-1">Schedule <span class="text-red-500">*</span></label>
                            <input type="text" id="schedule" name="schedule" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('schedule') border-red-500 @enderror" 
                                   value="{{ old('schedule', $course->schedule) }}"
                                   placeholder="e.g., Monday & Wednesday, 19:00 - 21:00">
                            @error('schedule')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Link -->
                        <div>
                            <label for="link_payment" class="block text-sm font-medium text-gray-700 mb-1">Payment Link <span class="text-red-500">*</span></label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                    https://
                                </span>
                                <input type="text" id="link_payment" name="link_payment" 
                                       class="focus:ring-blue-500 focus:border-blue-500 flex-1 block w-full rounded-none rounded-r-md sm:text-sm border-gray-300 @error('link_payment') border-red-500 @enderror" 
                                       placeholder="example.com/payment"
                                       value="{{ old('link_payment', $course->link_payment) }}">
                            </div>
                            @error('link_payment')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Course Image</label>
                            <input type="hidden" name="oldImage" value="{{ $course->image }}">
                            <div class="mt-1 flex items-center">
                                @if($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}" class="w-32 h-32 object-cover rounded-md border-2 border-dashed border-gray-300 img-preview">
                                @else
                                    <div class="w-32 h-32 flex items-center justify-center bg-gray-100 rounded-md border-2 border-dashed border-gray-300">
                                        <span class="text-gray-400 text-sm">No image</span>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <input type="file" id="image" name="image" 
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                           onchange="previewImage()">
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG up to 2MB</p>
                                </div>
                            </div>
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Course Description -->
                        <div>
                            <label for="body" class="block text-sm font-medium text-gray-700 mb-1">Course Description <span class="text-red-500">*</span></label>
                            @error('body')
                                <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                            @enderror
                            <input id="body" type="hidden" name="body" value="{{ old('body', $course->body) }}">
                            <trix-editor input="body" class="prose max-w-none min-h-[300px] rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></trix-editor>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="pt-6 border-t border-gray-200 flex justify-end space-x-3">
                        <a href="{{ route('courses.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Update Course
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const title = document.querySelector('#title');
    const slug = document.querySelector('#slug');

    title.addEventListener('change', function() {
        fetch('/dashboard/courses/checkSlug?title=' + title.value)
            .then(response => response.json())
            .then(data => slug.value = data.slug)
    });

    document.addEventListener('trix-file-accept', function(e) {
        e.preventDefault();
    });

    function previewImage() {
        const image = document.querySelector('#image');
        const imgPreview = document.querySelector('.img-preview');

        if (image.files && image.files[0]) {
            imgPreview.classList.remove('hidden');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
                imgPreview.style.display = 'block';
            }
        }
    }
</script>

@endsection
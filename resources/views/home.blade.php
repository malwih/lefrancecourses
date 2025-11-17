@extends('layouts.main')

@section('container')
<style>
    /* Animation Keyframes */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    /* Hero Section */
    .hero-gradient {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    }
    
    .floating {
        animation: float 6s ease-in-out infinite;
    }
    
    .card-hover {
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .card-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0,0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .btn-3d {
        position: relative;
        box-shadow: 0 4px 0 #1d4ed8, 0 5px 10px rgba(0, 0, 0, 0.2);
        transition: all 0.2s ease;
    }
    
    .btn-3d:active {
        transform: translateY(4px);
        box-shadow: 0 1px 0 #1d4ed8, 0 2px 5px rgba(0, 0, 0, 0.2);
    }
    
    .btn-3d:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 0 #1d4ed8, 0 7px 14px rgba(0, 0, 0, 0.2);
    }
    
    .feature-icon {
        @apply w-16 h-16 flex items-center justify-center rounded-2xl mb-6 text-blue-600 bg-blue-50 text-2xl;
        transition: all 0.3s ease;
    }
    
    .feature-card:hover .feature-icon {
        @apply bg-blue-100 transform scale-110;
    }
    
    /* Testimonial Card */
    .testimonial-card {
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 10px 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    /* Animated Underline */
    .animated-underline {
        position: relative;
        display: inline-block;
    }
    
    .animated-underline::after {
        content: '';
        position: absolute;
        width: 0;
        height: 3px;
        bottom: -5px;
        left: 0;
        background-color: #3b82f6;
        transition: width 0.3s ease;
    }
    
    .animated-underline:hover::after {
        width: 100%;
    }
    
    /* Skill Icons Animation */
    .skill-icon {
        transition: all 0.3s ease;
    }
    
    .skill-icon:hover {
        transform: translateY(-10px) scale(1.1);
    }
    
    /* Stats Counter */
    .stat-number {
        @apply text-4xl font-bold text-blue-600 mb-2;
        font-family: 'Poppins', sans-serif;
    }
    
    /* Course Card */
    .course-card {
        @apply bg-white rounded-xl overflow-hidden shadow-lg transition-all duration-300 hover:shadow-2xl;
    }
    
    .course-card:hover {
        transform: translateY(-5px);
    }
    
    .course-badge {
        @apply absolute top-4 right-4 bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full;
    }
</style>

<!-- Hero Section -->
<section class="hero-gradient text-white py-20 md:py-32 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row items-center">
            <div class="lg:w-1/2 mb-12 lg:mb-0 lg:pr-12" style="animation: fadeInUp 0.8s ease-out;">
                <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium mb-4">
                    #1 French Language School
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Master French with <span class="animated-underline">Native Speakers</span>
                </h1>
                <p class="text-xl text-blue-100 mb-8 max-w-lg">
                    Start your journey to fluency with our expert instructors and immersive learning experience.
                    Join thousands of successful students today!
                </p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="/courses" class="btn-3d bg-white text-blue-700 font-semibold py-4 px-8 rounded-lg text-center hover:bg-gray-100 transition-colors duration-300">
                        Explore Courses
                    </a>
                    <a href="#why-us" class="btn-3d border-2 border-white text-white font-semibold py-4 px-8 rounded-lg text-center hover:bg-white/10 transition-colors duration-300">
                        Learn More
                    </a>
                </div>
                <div class="mt-8 flex items-center space-x-6">
                    <div class="flex -space-x-2">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="Student">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="Student">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-10 h-10 rounded-full border-2 border-white" alt="Student">
                    </div>
                    <div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="ml-1 text-yellow-400">4.9</span>
                            <span class="text-blue-200 ml-2">(1,200+ reviews)</span>
                        </div>
                        <p class="text-blue-100 text-sm">Join 5,000+ happy students</p>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2 relative">
                <div class="relative z-10 floating">
                    <img src="../storage/img/hero-home.jpg" alt="French Language Learning" class="rounded-2xl shadow-2xl w-full max-w-2xl mx-auto">
                </div>
                <div class="absolute -bottom-8 -right-8 w-64 h-64 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
                <div class="absolute -top-8 -left-8 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
                <div class="absolute -bottom-8 left-20 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="p-6 rounded-xl bg-blue-50 transform transition-all duration-300 hover:scale-105">
                <div class="stat-number" data-count="5000">5000+</div>
                <p class="text-gray-600">Students Enrolled</p>
            </div>
            <div class="p-6 rounded-xl bg-blue-50 transform transition-all duration-300 hover:scale-105">
                <div class="stat-number" data-count="50">50</div>
                <p class="text-gray-600">Expert Instructors</p>
            </div>
            <div class="p-6 rounded-xl bg-blue-50 transform transition-all duration-300 hover:scale-105">
                <div class="stat-number" data-count="100">3</div>
                <p class="text-gray-600">Courses Available</p>
            </div>
            <div class="p-6 rounded-xl bg-blue-50 transform transition-all duration-300 hover:scale-105">
                <div class="stat-number" data-count="98">98%</div>
                <p class="text-gray-600">Success Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section id="why-us" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Why Choose Us
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                Excellence in <span class="text-blue-600">French Language</span> Education
            </h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="feature-card bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800">Expert Native Instructors</h3>
                <p class="text-gray-600">Learn from certified native French speakers with years of teaching experience and a passion for language education.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="feature-card bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800">Comprehensive Curriculum</h3>
                <p class="text-gray-600">Our structured program covers all language skills: speaking, listening, reading, and writing for all proficiency levels.</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="feature-card bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M12 17h.01" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800">Interactive Learning</h3>
                <p class="text-gray-600">Engage in live sessions, group discussions, and practical exercises to enhance your learning experience.</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Courses -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Our Courses
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                Popular <span class="text-blue-600">French Courses</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Choose from our wide range of French language courses designed for all levels, from complete beginners to advanced speakers.</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($courses->take(3) as $course)
            <div class="course-card group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                    <span class="course-badge {{ $loop->index % 2 == 0 ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                        {{ $course->level }}
                    </span>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-yellow-400 mb-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span class="text-gray-600 ml-1">4.9 ({{ rand(50, 200) }})</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $course->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($course->description, 100) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-semibold">{{ $course->price }}</span>
                        <a href="/courses/{{ $course->slug }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                            Learn More
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="/courses" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-300">
                View All Courses
                <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Testimonials
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                What Our <span class="text-blue-600">Students Say</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Don't just take our word for it. Here's what our students have to say about their learning experience with us.</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="testimonial-card p-8 rounded-xl">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah Johnson" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Sarah Johnson</h4>
                        <div class="flex text-yellow-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="text-gray-600 ml-1">5.0</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"The instructors at Le France Courses are amazing! I went from knowing zero French to holding conversations in just 3 months. The interactive lessons and supportive community made all the difference."</p>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="testimonial-card p-8 rounded-xl">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/men/54.jpg" alt="Michael Chen" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Michael Chen</h4>
                        <div class="flex text-yellow-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="text-gray-600 ml-1">4.9</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"I needed to learn French for work, and Le France Courses provided the perfect structured approach. The business French course was exactly what I needed to communicate confidently with my French-speaking clients."</p>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="testimonial-card p-8 rounded-xl">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emma Rodriguez" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold text-gray-900">Emma Rodriguez</h4>
                        <div class="flex text-yellow-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="text-gray-600 ml-1">5.0</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"As a complete beginner, I was nervous about learning French, but the teachers made it so easy and fun! The small class sizes and personalized attention really helped me progress quickly. Highly recommend!"</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your French Learning Journey?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">Join thousands of students who have successfully learned French with our proven teaching methods and expert instructors.</p>
        <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
            <a href="/courses" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-md text-blue-700 bg-white hover:bg-gray-100 transition-colors duration-200 shadow-lg hover:shadow-xl">
                Browse All Courses
            </a>
            <a href="/contact" class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-base font-medium rounded-md text-white hover:bg-white/10 transition-colors duration-200">
                Contact Us
                <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </a>
        </div>
    </div>
</section>


@endsection
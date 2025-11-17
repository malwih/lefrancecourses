<style>
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .nav-link {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 0;
        background-color: #3b82f6;
        transition: width 0.3s ease;
    }
    
    .nav-link:hover::after {
        width: 100%;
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
</style>

<header class="fixed w-full z-50 top-0 start-0 bg-white/90 backdrop-blur-md shadow-md h-16 md:flex items-center animate-fadeInDown" style="animation: fadeInDown 0.5s ease-out;">
    <div class="container mx-auto px-4 md:px-6 flex items-center justify-between">
        <a href="/" class="flex items-center space-x-2 group">
            <div class="relative">
                <div class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Le France
                </div>
                <div class="absolute -bottom-1 left-0 w-full h-0.5 bg-gradient-to-r from-blue-600 to-purple-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
            </div>
            <span class="text-xl font-light text-gray-700">Course</span>
        </a>
        
        <nav class="hidden md:flex items-center space-x-1">
            <a href="/" class="nav-link px-4 py-2 font-medium hover:text-blue-600 {{ request()->is('/') ? 'text-blue-600' : 'text-gray-700' }}">
                <span class="relative">Home</span>
            </a>
            <a href="/courses" class="nav-link px-4 py-2 font-medium hover:text-blue-600 {{ request()->is('courses') || request()->is('courses/*') ? 'text-blue-600' : 'text-gray-700' }}">
                <span class="relative">Courses</span>
            </a>
            <a href="/news" class="nav-link px-4 py-2 font-medium hover:text-blue-600 {{ request()->is('news') || request()->is('news/*') ? 'text-blue-600' : 'text-gray-700' }}">
                <span class="relative">News</span>
            </a>
        </nav>
        
        <div class="flex items-center space-x-4">
            @auth
                <div class="relative">
                    <div class="group relative">
                        <button id="multiLevelDropdownButton" class="flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg btn-3d transition-all duration-300" type="button">
                            <span>Welcome, {{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200 transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div id="multi-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-1 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 group-hover:delay-300">
                        <a href="/dashboard" class="block px-4 py-2 text-gray-800 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">
                            My Dashboard
                        </a>
                        <form action="/logout" method="post">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-gray-800 hover:bg-blue-50 hover:text-red-600 transition-colors duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                @if (!request()->is('login') && !request()->is('register'))
                    <a href="/login" class="hidden md:block">
                        <button type="button" class="flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg btn-3d transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Login</span>
                        </button>
                    </a>
                @endif
            @endauth
            
            <button data-collapse-toggle="navbar-sticky" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200" aria-controls="navbar-sticky" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>
    </div>
</header>
<div class="h-16"></div>
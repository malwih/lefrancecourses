<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-16 transition-transform -translate-x-full bg-white/90 backdrop-blur-md border-r border-gray-200 sm:translate-x-0" aria-label="Sidebar">
    <div class="h-full px-3 pb-4 overflow-y-auto">
        <!-- User Profile -->
        <div class="flex flex-col items-center mt-10 pt-10 pb-4 border-b border-gray-200">
            <div class="w-24 h-24 mb-3 rounded-full bg-gradient-to-br from-blue-400 via-blue-600 to-blue-800 p-1 transform transition-all duration-300 hover:scale-105">
                <div class="w-full h-full rounded-full bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
            </div>
            <h5 class="text-lg font-medium text-gray-900">{{ auth()->user()->name }}</h5>
            <span class="text-sm {{ auth()->user()->is_admin ? 'text-orange-500 font-medium' : 'text-gray-500' }}">
                {{ auth()->user()->is_admin ? 'Admin' : 'Student' }}
            </span>
        </div>

        <!-- Navigation -->
        <div class="space-y-2 mt-6">
            <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Main Menu</h3>
            <ul class="space-y-1">
                <li>
                    <a href="/dashboard" class="flex items-center p-2 text-gray-700 rounded-lg hover:bg-blue-50 group {{ request()->is('dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600 transition-colors duration-200 {{ request()->is('dashboard') ? 'text-blue-600' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span class="ml-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('myprofile.index') }}" class="flex items-center p-2 text-gray-700 rounded-lg hover:bg-blue-50 group {{ request()->routeIs('myprofile.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600 transition-colors duration-200 {{ request()->routeIs('myprofile.*') ? 'text-blue-600' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="ml-3">My Profile</span>
                    </a>
                </li>
            </ul>
        </div>

        @can('admin')
        <div class="space-y-2 mt-6">
            <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administrator</h3>
            <ul class="space-y-1">
                <li>
                    <a href="/dashboard/news" class="flex items-center p-2 text-gray-700 rounded-lg hover:bg-blue-50 group {{ request()->is('dashboard/news*') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600 transition-colors duration-200 {{ request()->is('dashboard/news*') ? 'text-blue-600' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <span class="ml-3">News</span>
                    </a>
                </li>
                <li>
                    <a href="/dashboard/courses" class="flex items-center p-2 text-gray-700 rounded-lg hover:bg-blue-50 group {{ request()->is('dashboard/courses*') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600 transition-colors duration-200 {{ request()->is('dashboard/courses*') ? 'text-blue-600' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span class="ml-3">Class Courses</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('studentList') }}" class="flex items-center p-2 text-gray-700 rounded-lg hover:bg-blue-50 group {{ request()->is('dashboard/student*') ? 'bg-blue-50 text-blue-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600 transition-colors duration-200 {{ request()->is('dashboard/student*') ? 'text-blue-600' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="ml-3">Student List</span>
                    </a>
                </li>
            </ul>
        </div>
        @endcan
    </div>
</aside>

<!-- Add this script at the bottom of your layout file -->
<script>
    // Handle mobile sidebar toggle
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.querySelector('[data-drawer-toggle="logo-sidebar"]');
        const sidebar = document.getElementById('logo-sidebar');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        }
    });
</script>
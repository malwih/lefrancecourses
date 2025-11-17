<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://kit-pro.fontawesome.com/releases/v5.15.1/css/pro.min.css" />
    @vite('resources/css/app.css')
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="https://img.icons8.com/ios-filled/50/3b82f6/graduation-cap.png" type="image/x-icon">
    <link rel="icon" href="https://img.icons8.com/ios-filled/50/3b82f6/graduation-cap.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="https://img.icons8.com/ios-filled/50/3b82f6/graduation-cap.png">
    <meta name="theme-color" content="#3b82f6">
    
    <title>@if(request()->is('/'))Le France Course @else Le France Course | {{ $title }} @endif</title>
</head>

<body>

    @include('partials.navbar')

    <div class="mx-auto w-full">
        @yield('container')
    </div>

    <script src="https://unpkg.com/flowbite@1.5.1/dist/flowbite.js"></script>
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-8 right-8 bg-blue-600 hover:bg-blue-700 text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition-all duration-300 transform translate-y-4 opacity-0 invisible">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <style>
        #backToTop {
            transition: all 0.3s ease-in-out;
        }
        #backToTop.visible {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }
        #backToTop:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>

    <script>
        // Back to Top Button
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });
        
        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
@include('partials.footer')
</html>
<?php
/**
 * Header Component
 * @param array $store - Thông tin cửa hàng
 */
?>
<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm shadow-md transition-colors duration-300">
    <nav class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-5">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/DuAnWebDatLichNail/" class="flex items-center hover:opacity-80 transition">
                    <img src="/DuAnWebDatLichNail/app/components/img/logo.png" alt="Pntbeauty Logo" class="h-20 w-auto">
                </a>
            </div>

            <!-- Center Menu -->
            <div class="hidden lg:flex items-center space-x-10">
                <a href="/DuAnWebDatLichNail/" class="nav-link text-gray-800 dark:text-gray-200 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium text-lg">
                    Home
                </a>
                <a href="/DuAnWebDatLichNail/about" class="nav-link text-gray-800 dark:text-gray-200 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium text-lg">
                    About Us
                </a>
                <a href="/DuAnWebDatLichNail/booking" class="nav-link text-gray-800 dark:text-gray-200 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium text-lg">
                    Bookings
                </a>
                <a href="/DuAnWebDatLichNail/services" class="nav-link text-gray-800 dark:text-gray-200 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium text-lg">
                    Services
                </a>
                <a href="/DuAnWebDatLichNail/contact" class="nav-link text-gray-800 dark:text-gray-200 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium text-lg">
                    Contact
                </a>
                <a href="/DuAnWebDatLichNail/gallery" class="nav-link text-gray-800 dark:text-gray-200 hover:text-amber-600 dark:hover:text-amber-400 transition font-medium text-lg">
                    Gallery
                </a>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center space-x-5">
                <!-- Dark Mode Toggle -->
                <button id="darkModeToggle" class="p-3 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-yellow-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    <svg id="sunIcon" class="w-6 h-6 hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 00-1.414 1.414l2.12 2.12a1 1 0 001.414-1.414zM2.05 6.464a1 1 0 000-1.414L.636 3.636a1 1 0 00-1.414 1.414l1.414 1.414a1 1 0 001.414 0zm12.728 0l1.414-1.414a1 1 0 000-1.414l-1.414-1.414a1 1 0 00-1.414 1.414l1.414 1.414a1 1 0 001.414 0zM10 18a1 1 0 01-1-1v-2a1 1 0 112 0v2a1 1 0 01-1 1z" clip-rule="evenodd"/>
                    </svg>
                    <svg id="moonIcon" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                    </svg>
                </button>

                <!-- Cart Icon -->
                <button class="p-3 rounded-full bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300 hover:bg-amber-200 dark:hover:bg-amber-800 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </button>

                <!-- Book Now Button -->
                <a href="/DuAnWebDatLichNail/booking" class="hidden md:inline-block px-8 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-full font-bold text-lg hover:shadow-xl transition transform hover:scale-105">
                    Book Now
                </a>
            </div>
        </div>
    </nav>
</header>

<!-- Spacer for fixed header -->
<div class="h-24"></div>

<script>
document.getElementById('darkModeToggle')?.addEventListener('click', function() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
    updateDarkModeIcons();
});

function updateDarkModeIcons() {
    const isDark = document.documentElement.classList.contains('dark');
    document.getElementById('sunIcon').classList.toggle('hidden', !isDark);
    document.getElementById('moonIcon').classList.toggle('hidden', isDark);
}

// Initialize dark mode from localStorage
if (localStorage.getItem('darkMode') === 'true') {
    document.documentElement.classList.add('dark');
}
updateDarkModeIcons();

// Active navigation link
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        
        // Check if current path matches link path
        if (currentPath === linkPath || 
            (linkPath !== '/DuAnWebDatLichNail/' && currentPath.startsWith(linkPath))) {
            link.classList.add('text-amber-600', 'dark:text-amber-400', 'font-bold');
            link.classList.remove('text-gray-800', 'dark:text-gray-200');
            
            // Add underline indicator
            link.style.borderBottom = '3px solid';
            link.style.borderColor = 'currentColor';
            link.style.paddingBottom = '4px';
        }
    });
});
</script>

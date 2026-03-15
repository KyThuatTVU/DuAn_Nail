<?php
/**
 * Header Component
 * @param array $store - Thông tin cửa hàng
 */
?>
<header id="mainHeader" class="fixed top-0 left-0 right-0 z-50 bg-white/98 dark:bg-gray-900/98 backdrop-blur-md shadow-sm transition-all duration-300">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-24">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/DuAnWebDatLichNail/" class="flex items-center hover:opacity-80 transition">
                    <div class="w-24 h-24 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center shadow-lg transition-all duration-300" id="logoContainer">
                        <img src="/DuAnWebDatLichNail/app/components/img/logo.png" alt="Pntbeauty Logo" class="h-20 w-20 rounded-full object-cover transition-all duration-300" id="logoImg">
                    </div>
                </a>
            </div>

            <!-- Center Menu -->
            <div class="hidden lg:flex items-center space-x-12">
                <a href="/DuAnWebDatLichNail/" class="nav-link text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold text-lg">
                    Home
                </a>
                <a href="/DuAnWebDatLichNail/about" class="nav-link text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold text-lg">
                    About
                </a>
                <a href="/DuAnWebDatLichNail/services" class="nav-link text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold text-lg">
                    Services
                </a>
                <a href="/DuAnWebDatLichNail/gallery" class="nav-link text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold text-lg">
                    Gallery
                </a>
                <a href="/DuAnWebDatLichNail/contact" class="nav-link text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold text-lg">
                    Contact
                </a>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center space-x-3">
                <!-- Dark Mode Toggle -->
                <button id="darkModeToggle" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-600 dark:text-gray-400 transition">
                    <svg id="sunIcon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 00-1.414 1.414l2.12 2.12a1 1 0 001.414-1.414zM2.05 6.464a1 1 0 000-1.414L.636 3.636a1 1 0 00-1.414 1.414l1.414 1.414a1 1 0 001.414 0zm12.728 0l1.414-1.414a1 1 0 000-1.414l-1.414-1.414a1 1 0 00-1.414 1.414l1.414 1.414a1 1 0 001.414 0zM10 18a1 1 0 01-1-1v-2a1 1 0 112 0v2a1 1 0 01-1 1z" clip-rule="evenodd"/>
                    </svg>
                    <svg id="moonIcon" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                    </svg>
                </button>

                <!-- Book Now Button -->
                <a href="/DuAnWebDatLichNail/booking" class="px-8 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-full font-bold text-lg hover:shadow-lg transition transform hover:scale-105">
                    Book Now
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="flex flex-col space-y-4">
                <a href="/DuAnWebDatLichNail/" class="nav-link-mobile text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold py-2 text-lg">
                    Home
                </a>
                <a href="/DuAnWebDatLichNail/about" class="nav-link-mobile text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold py-2 text-lg">
                    About
                </a>
                <a href="/DuAnWebDatLichNail/services" class="nav-link-mobile text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold py-2 text-lg">
                    Services
                </a>
                <a href="/DuAnWebDatLichNail/gallery" class="nav-link-mobile text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold py-2 text-lg">
                    Gallery
                </a>
                <a href="/DuAnWebDatLichNail/contact" class="nav-link-mobile text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold py-2 text-lg">
                    Contact
                </a>
            </div>
        </div>
    </nav>
</header>

<!-- Spacer for fixed header -->
<div class="h-24"></div>

<script>
// Dark Mode Toggle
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

// Mobile Menu Toggle
document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenu.classList.toggle('hidden');
});

// Scroll Effect - Shrink header on scroll
let lastScroll = 0;
const header = document.getElementById('mainHeader');
const logo = document.getElementById('logoImg');
const logoContainer = document.getElementById('logoContainer');

window.addEventListener('scroll', function() {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 50) {
        header.classList.add('shadow-md');
        header.querySelector('nav > div').classList.remove('h-24');
        header.querySelector('nav > div').classList.add('h-20');
        logoContainer.classList.remove('w-24', 'h-24');
        logoContainer.classList.add('w-20', 'h-20');
        logo.classList.remove('h-20', 'w-20');
        logo.classList.add('h-16', 'w-16');
    } else {
        header.classList.remove('shadow-md');
        header.querySelector('nav > div').classList.remove('h-20');
        header.querySelector('nav > div').classList.add('h-24');
        logoContainer.classList.remove('w-20', 'h-20');
        logoContainer.classList.add('w-24', 'h-24');
        logo.classList.remove('h-16', 'w-16');
        logo.classList.add('h-20', 'w-20');
    }
    
    lastScroll = currentScroll;
});

// Active navigation link
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link, .nav-link-mobile');
    
    navLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        
        // Check if current path matches link path
        if (currentPath === linkPath || 
            (linkPath !== '/DuAnWebDatLichNail/' && currentPath.startsWith(linkPath))) {
            link.classList.add('text-amber-600', 'dark:text-amber-400', 'font-bold');
            link.classList.remove('text-gray-700', 'dark:text-gray-300');
        }
    });
});
</script>

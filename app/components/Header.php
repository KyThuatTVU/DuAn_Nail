<?php
/**
 * Header Component
 * @param array $store - Thông tin cửa hàng
 */
?>
<!-- Top Bar -->
<div class="bg-gray-900 dark:bg-black text-white py-3 fixed top-0 left-0 right-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-2 sm:gap-4 text-xs sm:text-sm">
            <!-- Left: Phone -->
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                </svg>
                <a href="tel:0452369009" class="hover:text-amber-400 transition">0452 369 009</a>
            </div>

            <!-- Center: Opening Hours -->
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                <span>Opening Hours: <span class="font-semibold">8:00AM to 9:00PM</span></span>
            </div>

            <!-- Right: Social Links & Language -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <a href="https://facebook.com/pntbeauty" target="_blank" class="hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="https://twitter.com" target="_blank" class="hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" class="hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                    <a href="https://pinterest.com" target="_blank" class="hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.373 0 0 5.372 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/>
                        </svg>
                    </a>
                </div>
                
                <!-- Language Selector -->
                <select class="bg-transparent border border-gray-600 rounded px-2 py-1 text-xs hover:border-amber-400 transition focus:outline-none focus:border-amber-400">
                    <option value="en">🇬🇧 EN</option>
                    <option value="vi">🇻🇳 VI</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header id="mainHeader" class="fixed left-0 right-0 z-40 bg-white/98 dark:bg-gray-900/98 backdrop-blur-md shadow-sm transition-all duration-300" style="top: var(--topbar-height, 80px);">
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
                <a href="/DuAnWebDatLichNail/booking" class="nav-link text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold text-lg">
                    Booking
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
                <a href="/DuAnWebDatLichNail/booking" class="nav-link-mobile text-gray-700 dark:text-gray-300 hover:text-amber-600 dark:hover:text-amber-400 transition font-semibold py-2 text-lg">
                    Booking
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
<div id="headerSpacer" style="height: 176px;"></div>

<script>
// Calculate and set header heights dynamically
function updateHeaderHeights() {
    const topBar = document.querySelector('.bg-gray-900');
    const mainHeader = document.getElementById('mainHeader');
    const headerSpacer = document.getElementById('headerSpacer');
    
    if (topBar && mainHeader && headerSpacer) {
        const topBarHeight = topBar.offsetHeight;
        const mainHeaderHeight = mainHeader.offsetHeight;
        const totalHeight = topBarHeight + mainHeaderHeight;
        
        // Update CSS variable for main header position
        document.documentElement.style.setProperty('--topbar-height', topBarHeight + 'px');
        mainHeader.style.top = topBarHeight + 'px';
        
        // Update spacer height
        headerSpacer.style.height = totalHeight + 'px';
    }
}

// Update on load and resize
window.addEventListener('load', updateHeaderHeights);
window.addEventListener('resize', updateHeaderHeights);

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
    
    // Update heights when menu toggles
    setTimeout(updateHeaderHeights, 10);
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

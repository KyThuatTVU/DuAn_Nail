<?php
/**
 * Footer Component
 * @param array $store - Thông tin cửa hàng
 */
?>
<footer class="relative bg-cover bg-center text-white" style="background-image: url('/DuAnWebDatLichNail/app/components/img/footer-bg.jpg');">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/70"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Top Section with Logo and Info -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-12">
            
            <!-- Column 1: Logo & Description -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center">
                        <img src="/DuAnWebDatLichNail/app/components/img/logo.png" alt="Logo" class="w-14 h-14 rounded-full object-cover">
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">PNT Beauty</h3>
                        <p class="text-sm text-gray-300">Professional Nail Salon</p>
                    </div>
                </div>
                <p class="text-sm text-gray-300 leading-relaxed mb-4">
                    Professional nail salon group with 3 locations across Sydney. Specialising in premium nail care services with expert technicians and quality products.
                </p>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-10 h-10 bg-pink-500 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold">0452 369 009</span>
                </div>
                <p class="text-xs text-gray-400 ml-12">
                    Sydney, NSW - Australia
                </p>
                <p class="text-xs text-gray-400 ml-12 mt-1">
                    Open: Mon-Sun 9:00AM - 9:00PM
                </p>
            </div>

            <!-- Column 2: MENU -->
            <div>
                <h3 class="text-lg font-bold mb-4 border-b-2 border-pink-500 pb-2 inline-block">MENU</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="/DuAnWebDatLichNail/" class="hover:text-pink-400 transition flex items-center gap-2">
                        <span>›</span> Home
                    </a></li>
                    <li><a href="/DuAnWebDatLichNail/about" class="hover:text-pink-400 transition flex items-center gap-2">
                        <span>›</span> About
                    </a></li>
                    <li><a href="/DuAnWebDatLichNail/services" class="hover:text-pink-400 transition flex items-center gap-2">
                        <span>›</span> Services
                    </a></li>
                    <li><a href="/DuAnWebDatLichNail/booking" class="hover:text-pink-400 transition flex items-center gap-2">
                        <span>›</span> Booking
                    </a></li>
                    <li><a href="/DuAnWebDatLichNail/gallery" class="hover:text-pink-400 transition flex items-center gap-2">
                        <span>›</span> Gallery
                    </a></li>
                    <li><a href="/DuAnWebDatLichNail/contact" class="hover:text-pink-400 transition flex items-center gap-2">
                        <span>›</span> Contact
                    </a></li>
                </ul>
            </div>

            <!-- Column 3: NAIL SERVICES -->
            <div>
                <h3 class="text-lg font-bold mb-4 border-b-2 border-pink-500 pb-2 inline-block">NAIL SERVICES</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center gap-2">
                        <span>›</span> Classic Manicure
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> Gel Manicure
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> Acrylic Full Set
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> Nail Art Design
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> Classic Pedicure
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> Spa Pedicure
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> Russian Manicure
                    </li>
                    <li class="flex items-center gap-2">
                        <span>›</span> BIAB Nails
                    </li>
                </ul>
            </div>

            <!-- Column 4: OUR LOCATIONS -->
            <div>
                <h3 class="text-lg font-bold mb-4 border-b-2 border-pink-500 pb-2 inline-block">OUR LOCATIONS</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-2">
                        <span class="text-pink-400 mt-1">📍</span>
                        <div>
                            <p class="font-bold text-white">Professionals Shop</p>
                            <p class="text-gray-300">19, 2 Olive Road<br/>Baulkham Hill NSW 2153</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-pink-400 mt-1">📍</span>
                        <div>
                            <p class="font-bold text-white">Ruby Nails Shop</p>
                            <p class="text-gray-300">16, Lennox Village Shopping Centre<br/>Emu Plains NSW 2750</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-pink-400 mt-1">📍</span>
                        <div>
                            <p class="font-bold text-white">Fresh Nails Shop</p>
                            <p class="text-gray-300">10, Emerton Village Shopping Centre<br/>Emerton NSW 2770</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="flex justify-center items-center gap-4 mb-8 flex-wrap">
            <span class="text-sm text-gray-400">Payment Methods:</span>
            <div class="flex gap-3">
                <div class="bg-white rounded px-3 py-1">
                    <span class="text-blue-600 font-bold text-sm">ATM</span>
                </div>
                <div class="bg-white rounded px-3 py-1">
                    <span class="text-gray-700 font-bold text-sm">VISA</span>
                </div>
                <div class="bg-white rounded px-3 py-1">
                    <span class="text-blue-600 font-bold text-sm">JCB</span>
                </div>
                <div class="bg-white rounded px-3 py-1">
                    <span class="text-orange-600 font-bold text-sm">MasterCard</span>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center text-sm text-gray-400 border-t border-gray-700 pt-6">
            <p>&copy; 2026 PNT Beauty - Professional Nail Salon. All rights reserved.</p>
        </div>
    </div>
</footer>

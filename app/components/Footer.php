<?php
/**
 * Footer Component
 * @param array $store - Thông tin cửa hàng
 */
?>
<footer class="bg-gray-900 dark:bg-black text-white py-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <!-- About -->
            <div>
                <h3 class="text-lg font-bold mb-4 text-amber-400">J.Aesthetic</h3>
                <p class="text-gray-400 text-sm">Premium nail salon in Gladesville, Sydney. Specialising in professional nail care and luxury beauty treatments.</p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-bold mb-4 text-amber-400">Quick Links</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="/" class="hover:text-amber-400 transition">Home</a></li>
                    <li><a href="/services" class="hover:text-amber-400 transition">Services</a></li>
                    <li><a href="/gallery" class="hover:text-amber-400 transition">Gallery</a></li>
                    <li><a href="/contact" class="hover:text-amber-400 transition">Contact</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-lg font-bold mb-4 text-amber-400">Contact</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>📍 267 Victoria Rd, Gladesville NSW 2111</li>
                    <li>📞 (02) 9879 1234</li>
                    <li>✉️ info@jaesthetic.com.au</li>
                </ul>
            </div>

            <!-- Social -->
            <div>
                <h3 class="text-lg font-bold mb-4 text-amber-400">Follow Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                        <span class="text-sm">f</span>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                        <span class="text-sm">📷</span>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                        <span class="text-sm">▶</span>
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-gray-800 mb-8">

        <!-- Bottom -->
        <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
            <p>&copy; 2026 J.Aesthetic. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-amber-400 transition">Privacy Policy</a>
                <a href="#" class="hover:text-amber-400 transition">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

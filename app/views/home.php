<?php
ob_start();
?>

<!-- Hero Section -->
<section class="relative h-screen bg-gradient-to-br from-amber-50 to-amber-100 dark:from-gray-900 dark:to-gray-800 flex items-center justify-center overflow-hidden">
    <!-- Background Banner -->
    <div class="absolute inset-0">
        <img src="/DuAnWebDatLichNail/app/components/img/banner.png" alt="J.Aesthetic Banner" class="w-full h-full object-cover opacity-90">
        <div class="absolute inset-0 bg-black/30"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 drop-shadow-lg">
            Pntbeauty
        </h1>
        <p class="text-xl md:text-2xl text-white mb-8 max-w-2xl mx-auto drop-shadow-md">
            Premium nail salon in Gladesville, Sydney. Where luxury beauty treatments meet expert craftsmanship.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/DuAnWebDatLichNail/booking" class="px-8 py-4 bg-gradient-to-r from-amber-400 to-amber-600 text-white rounded-full font-bold hover:shadow-lg transition transform hover:scale-105">
                Book Your Appointment
            </a>
            <a href="/DuAnWebDatLichNail/services" class="px-8 py-4 border-2 border-white text-white rounded-full font-bold hover:bg-white/10 transition">
                Explore Services
            </a>
        </div>
    </div>
</section>

<!-- Featured Services -->
<section class="py-20 bg-[#ebe5d9] dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-gray-900 dark:text-white">Our Services</h2>
        <p class="text-center text-gray-600 dark:text-gray-400 mb-16">
            Discover our premium nail care services at our Victoria Road salon
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left - Service Card Image -->
            <div class="relative">
                <img src="/DuAnWebDatLichNail/app/components/img/manicure-services.jpg" alt="Manicure Services" class="w-full rounded-lg shadow-xl">
            </div>
            
            <!-- Right - Service Details -->
            <div>
                <h3 class="text-3xl md:text-4xl font-bold mb-6 text-gray-900 dark:text-white">
                    Manicure Services in Gladesville
                </h3>
                <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed">
                    Experience premium manicure care at our <span class="font-semibold">Gladesville salon</span> with expert shaping, gentle cuticle work and flawless colour application.
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed">
                    Our experienced technicians deliver beautiful, long-lasting results using professional-grade products and meticulous attention to detail.
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                    From classic polish to durable Shellac gel, every manicure is tailored to your preferences with precision filing, thorough buffing, and perfect polish application.
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                    Relax in our comfortable salon while we transform your nails into works of art.
                </p>
                
                <!-- Pricing List -->
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-700 dark:text-gray-300">
                        <span class="w-2 h-2 bg-amber-600 rounded-full mr-3"></span>
                        <span>Manicures with Shellac: <span class="font-semibold">A$65 / 50 mins</span></span>
                    </li>
                    <li class="flex items-center text-gray-700 dark:text-gray-300">
                        <span class="w-2 h-2 bg-amber-600 rounded-full mr-3"></span>
                        <span>Regular Polish Manicure: <span class="font-semibold">A$55 / 40 mins</span></span>
                    </li>
                    <li class="flex items-center text-gray-700 dark:text-gray-300">
                        <span class="w-2 h-2 bg-amber-600 rounded-full mr-3"></span>
                        <span>Buff, Shape + Shellac: <span class="font-semibold">A$55 / 35 mins</span></span>
                    </li>
                    <li class="flex items-center text-gray-700 dark:text-gray-300">
                        <span class="w-2 h-2 bg-amber-600 rounded-full mr-3"></span>
                        <span>Buff, Shape + Regular Polish: <span class="font-semibold">A$40 / 30 mins</span></span>
                    </li>
                </ul>
                
                <a href="/DuAnWebDatLichNail/services" class="inline-block px-8 py-3 bg-gray-600 text-white rounded-full font-bold hover:bg-gray-700 transition">
                    Find out more
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<section class="py-20 bg-[#f5f1e8] dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Trusted Brands -->
        <div class="mb-16">
            <h3 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">
                Trusted by leading brands
            </h3>
            <div class="flex items-center justify-center space-x-12 md:space-x-20 overflow-x-auto">
                <img src="/DuAnWebDatLichNail/app/components/img/brand1.png" alt="News Corp" class="h-8 md:h-10 grayscale hover:grayscale-0 transition opacity-60 hover:opacity-100">
                <img src="/DuAnWebDatLichNail/app/components/img/brand2.png" alt="Vogue" class="h-8 md:h-10 grayscale hover:grayscale-0 transition opacity-60 hover:opacity-100">
                <img src="/DuAnWebDatLichNail/app/components/img/brand3.png" alt="New Daily" class="h-8 md:h-10 grayscale hover:grayscale-0 transition opacity-60 hover:opacity-100">
                <img src="/DuAnWebDatLichNail/app/components/img/brand4.png" alt="Daily Mail" class="h-8 md:h-10 grayscale hover:grayscale-0 transition opacity-60 hover:opacity-100">
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Left Column - 2 images stacked -->
            <div class="space-y-4">
                <div class="rounded-2xl overflow-hidden shadow-lg">
                    <img src="/DuAnWebDatLichNail/app/components/img/gallery1.jpg" alt="Nail Design 1" class="w-full h-80 object-cover hover:scale-105 transition duration-300">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-lg">
                    <img src="/DuAnWebDatLichNail/app/components/img/gallery2.jpg" alt="Nail Design 2" class="w-full h-80 object-cover hover:scale-105 transition duration-300">
                </div>
            </div>
            
            <!-- Center Column - 1 large image -->
            <div class="md:col-span-2">
                <div class="rounded-2xl overflow-hidden shadow-lg h-full">
                    <img src="/DuAnWebDatLichNail/app/components/img/gallery3.jpg" alt="Nail Design 3" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="/DuAnWebDatLichNail/gallery" class="inline-block px-8 py-3 border-2 border-gray-800 dark:border-gray-200 text-gray-800 dark:text-gray-200 rounded-full font-bold hover:bg-gray-800 hover:text-white dark:hover:bg-gray-200 dark:hover:text-gray-900 transition">
                View Full Gallery
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-20 bg-[#f5f1e8] dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div>
                <p class="text-amber-600 text-sm mb-2">📍 267 VICTORIA RD, GLADESVILLE NSW 2111</p>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900 dark:text-white">
                    Nail Salon in Gladesville, NSW, Sydney
                </h2>
                <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed">
                    Looking for professional <span class="font-semibold">nails in Gladesville</span>?
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed">
                    Pntbeauty is Gladesville's trusted destination for expert nail care, offering Russian manicures, BIAB nails, GEL X extensions, nail art, and premium nail services.
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                    Our <span class="font-semibold">nail salon Gladesville</span> clients love combines expert technique, premium products, and a luxurious atmosphere at our convenient Victoria Road location.
                </p>
                <a href="/DuAnWebDatLichNail/booking" class="inline-block px-8 py-3 border-2 border-amber-600 text-amber-600 dark:text-amber-400 rounded-full font-bold hover:bg-amber-50 dark:hover:bg-gray-800 transition">
                    Book Your Appointment
                </a>
            </div>
            
            <!-- Right Gallery Grid -->
            <div class="relative">
                <div class="grid grid-cols-3 gap-3">
                    <!-- Row 1 -->
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail1.jpg" alt="Nail Design 1" class="w-full h-32 object-cover">
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail2.jpg" alt="Nail Design 2" class="w-full h-32 object-cover">
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail3.jpg" alt="Nail Design 3" class="w-full h-32 object-cover">
                    </div>
                    
                    <!-- Row 2 -->
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail4.jpg" alt="Nail Design 4" class="w-full h-32 object-cover">
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail5.jpg" alt="Nail Design 5" class="w-full h-32 object-cover">
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail6.jpg" alt="Nail Design 6" class="w-full h-32 object-cover">
                    </div>
                    
                    <!-- Row 3 with Business Card -->
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail7.jpg" alt="Nail Design 7" class="w-full h-32 object-cover">
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-md bg-white p-4 flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-xs font-bold mb-1">NAIL SALON IN SYDNEY</p>
                            <p class="text-2xl font-bold text-amber-600">Pntbeauty</p>
                            <p class="text-xs mt-1">🌸</p>
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-md">
                        <img src="/DuAnWebDatLichNail/app/components/img/nail8.jpg" alt="Nail Design 8" class="w-full h-32 object-cover">
                    </div>
                </div>
                
                <!-- Call Us Button -->
                <a href="tel:+61298791234" class="fixed bottom-8 right-8 bg-green-500 text-white px-6 py-3 rounded-full shadow-lg hover:bg-green-600 transition flex items-center space-x-2 z-50">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                    <span class="font-bold">Call Us</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-amber-400 to-amber-600 dark:from-amber-900 dark:to-amber-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Ready to Experience Luxury?</h2>
        <p class="text-xl text-amber-50 mb-8">
            Book your appointment today and discover the Pntbeauty difference.
        </p>
        <a href="/DuAnWebDatLichNail/booking" class="inline-block px-8 py-4 bg-white text-amber-600 rounded-full font-bold hover:shadow-lg transition transform hover:scale-105">
            Book Now
        </a>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-gray-900 dark:text-white">Frequently Asked Questions</h2>
        <p class="text-center text-gray-600 dark:text-gray-400 mb-12">
            Everything you need to know about our nail salon services
        </p>
        
        <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                <button class="faq-question w-full px-6 py-5 text-left bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-750 transition flex justify-between items-center">
                    <span class="font-semibold text-lg text-gray-900 dark:text-white">How long does a manicure appointment take?</span>
                    <svg class="faq-icon w-6 h-6 text-amber-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 py-4 bg-white dark:bg-gray-900">
                    <p class="text-gray-700 dark:text-gray-300">
                        Our manicure services typically take between 30-50 minutes depending on the service you choose. A regular polish manicure takes about 40 minutes, while a Shellac manicure takes approximately 50 minutes.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                <button class="faq-question w-full px-6 py-5 text-left bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-750 transition flex justify-between items-center">
                    <span class="font-semibold text-lg text-gray-900 dark:text-white">Do I need to book an appointment in advance?</span>
                    <svg class="faq-icon w-6 h-6 text-amber-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 py-4 bg-white dark:bg-gray-900">
                    <p class="text-gray-700 dark:text-gray-300">
                        Yes, we highly recommend booking in advance to secure your preferred time slot. You can book online through our website or call us at 0452 369 009. Walk-ins are welcome subject to availability.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                <button class="faq-question w-full px-6 py-5 text-left bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-750 transition flex justify-between items-center">
                    <span class="font-semibold text-lg text-gray-900 dark:text-white">What is the difference between regular polish and Shellac?</span>
                    <svg class="faq-icon w-6 h-6 text-amber-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 py-4 bg-white dark:bg-gray-900">
                    <p class="text-gray-700 dark:text-gray-300">
                        Regular polish typically lasts 5-7 days and air dries, while Shellac is a gel polish that lasts 2-3 weeks and requires UV/LED curing. Shellac provides a more durable, chip-resistant finish with high shine.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                <button class="faq-question w-full px-6 py-5 text-left bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-750 transition flex justify-between items-center">
                    <span class="font-semibold text-lg text-gray-900 dark:text-white">Where is your salon located?</span>
                    <svg class="faq-icon w-6 h-6 text-amber-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 py-4 bg-white dark:bg-gray-900">
                    <p class="text-gray-700 dark:text-gray-300">
                        We're conveniently located at 267 Victoria Road, Gladesville NSW 2111. We have parking available nearby and are easily accessible by public transport.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                <button class="faq-question w-full px-6 py-5 text-left bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-750 transition flex justify-between items-center">
                    <span class="font-semibold text-lg text-gray-900 dark:text-white">What payment methods do you accept?</span>
                    <svg class="faq-icon w-6 h-6 text-amber-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 py-4 bg-white dark:bg-gray-900">
                    <p class="text-gray-700 dark:text-gray-300">
                        We accept cash, all major credit cards (Visa, Mastercard, Amex), and EFTPOS. Payment is required at the end of your service.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                <button class="faq-question w-full px-6 py-5 text-left bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-750 transition flex justify-between items-center">
                    <span class="font-semibold text-lg text-gray-900 dark:text-white">Do you offer nail art and custom designs?</span>
                    <svg class="faq-icon w-6 h-6 text-amber-600 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-6 py-4 bg-white dark:bg-gray-900">
                    <p class="text-gray-700 dark:text-gray-300">
                        Yes! We specialize in custom nail art and designs. Our experienced technicians can create anything from simple accent nails to intricate designs. Additional charges may apply depending on complexity.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Location & Contact Section -->
<section class="py-20 bg-[#f5f1e8] dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-gray-900 dark:text-white">Visit Pntbeauty – Nail Salon in Sydney</h2>
        <p class="text-center text-gray-600 dark:text-gray-400 mb-12 max-w-3xl mx-auto">
            Located in the heart of Gladesville, Pntbeauty is a boutique nail salon in Sydney offering a unique beauty experience that blends precision and care. From expert Russian manicures and BIAB overlays to brow shaping and lash lifts, every service is designed to enhance your natural beauty in a calm, modern setting.
        </p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <!-- Map -->
            <div class="rounded-lg overflow-hidden shadow-xl h-96">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3314.8!2d151.1!3d-33.8!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzPCsDQ4JzAwLjAiUyAxNTHCsDA2JzAwLjAiRQ!5e0!3m2!1sen!2sau!4v1234567890"
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
            
            <!-- Contact Info -->
            <div>
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Contact Information</h3>
                    
                    <!-- Phone -->
                    <div class="flex items-start mb-6">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Phone</p>
                            <a href="tel:0452369009" class="text-lg font-semibold text-gray-900 dark:text-white hover:text-amber-600">0452 369 009</a>
                        </div>
                    </div>
                    
                    <!-- Address -->
                    <div class="flex items-start mb-6">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">267 Victoria Rd, Gladesville NSW 2111</p>
                        </div>
                    </div>
                    
                    <!-- Opening Hours -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Opening Hours</p>
                            <ul class="space-y-1 text-gray-700 dark:text-gray-300">
                                <li class="flex justify-between"><span>Monday:</span> <span class="font-semibold">9:30 AM - 6:30 PM</span></li>
                                <li class="flex justify-between"><span>Tuesday:</span> <span class="font-semibold">9:30 AM - 7:30 PM</span></li>
                                <li class="flex justify-between"><span>Wednesday:</span> <span class="font-semibold">9:30 AM - 6:30 PM</span></li>
                                <li class="flex justify-between"><span>Thursday:</span> <span class="font-semibold">9:30 AM - 8:30 PM</span></li>
                                <li class="flex justify-between"><span>Friday:</span> <span class="font-semibold">9:30 AM - 5:30 PM</span></li>
                                <li class="flex justify-between"><span>Saturday:</span> <span class="font-semibold">9:30 AM - 5:30 PM</span></li>
                                <li class="flex justify-between"><span>Sunday:</span> <span class="font-semibold">10:00 AM - 5:00 PM</span></li>
                            </ul>
                        </div>
                    </div>
                    
                    <p class="mt-6 text-sm text-gray-600 dark:text-gray-400 italic">
                        Pop in for a pamper session or book ahead online — expert beauty care is just around the corner.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// FAQ Accordion functionality
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        const icon = button.querySelector('.faq-icon');
        
        // Toggle current FAQ
        answer.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    });
});
</script>

<?php
$content = ob_get_clean();
$title = 'Pntbeauty - Premium Nail Salon in Gladesville, Sydney';
require_once APP_PATH . '/views/layout.php';
?>

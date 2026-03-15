<?php
ob_start();
?>

<!-- Page Header -->
<section class="relative overflow-hidden" style="height: 500px;">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="/DuAnWebDatLichNail/app/components/img/h17.jpg" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 h-full flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-6xl md:text-7xl font-bold text-white mb-4 drop-shadow-lg">Our Services</h1>
            <p class="text-2xl text-white drop-shadow-md">Professional nail care services tailored to your needs</p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 bg-[#d4c5b0] dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($services as $service): ?>
                <?php include APP_PATH . '/components/ServiceCard.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Service Categories -->
<section class="py-20 bg-gradient-to-b from-[#d4c5b0] to-[#c9b8a0] dark:from-gray-800 dark:to-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-900 dark:text-white font-sans">Service Categories</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Manicures -->
            <div class="group relative bg-gradient-to-br from-pink-50 to-pink-100 dark:from-pink-900/20 dark:to-pink-800/20 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-pink-200/50 dark:border-pink-700/50 flex flex-col md:flex-row">
                <!-- Image -->
                <div class="relative mb-6 md:mb-0 md:mr-6 h-48 md:h-auto md:w-1/3 rounded-lg overflow-hidden shadow-md flex-shrink-0">
                    <img src="/DuAnWebDatLichNail/app/components/img/dv1.jpg" alt="Manicures" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                
                <div class="relative z-10 flex-1">
                    <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white font-sans">
                        Manicures
                    </h3>
                    <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed font-sans">
                        From classic French manicures to trendy nail art designs, our expert technicians deliver flawless results.
                    </p>
                    <ul class="space-y-2 text-gray-700 dark:text-gray-300 font-sans">
                        <li class="flex items-center"><span class="text-pink-500 mr-2">•</span> Classic Manicure</li>
                        <li class="flex items-center"><span class="text-pink-500 mr-2">•</span> Gel Manicure</li>
                        <li class="flex items-center"><span class="text-pink-500 mr-2">•</span> Acrylic Nails</li>
                        <li class="flex items-center"><span class="text-pink-500 mr-2">•</span> Nail Art Design</li>
                    </ul>
                </div>
            </div>

            <!-- Pedicures -->
            <div class="group relative bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-blue-200/50 dark:border-blue-700/50 flex flex-col md:flex-row">
                <!-- Image -->
                <div class="relative mb-6 md:mb-0 md:mr-6 h-48 md:h-auto md:w-1/3 rounded-lg overflow-hidden shadow-md flex-shrink-0">
                    <img src="/DuAnWebDatLichNail/app/components/img/dv2.jpg" alt="Pedicures" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                
                <div class="relative z-10 flex-1">
                    <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white font-sans">
                        Pedicures
                    </h3>
                    <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed font-sans">
                        Relax and rejuvenate with our luxurious pedicure treatments using premium products.
                    </p>
                    <ul class="space-y-2 text-gray-700 dark:text-gray-300 font-sans">
                        <li class="flex items-center"><span class="text-blue-500 mr-2">•</span> Classic Pedicure</li>
                        <li class="flex items-center"><span class="text-blue-500 mr-2">•</span> Gel Pedicure</li>
                        <li class="flex items-center"><span class="text-blue-500 mr-2">•</span> Spa Pedicure</li>
                        <li class="flex items-center"><span class="text-blue-500 mr-2">•</span> Foot Massage</li>
                    </ul>
                </div>
            </div>

            <!-- Special Treatments -->
            <div class="group relative bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-purple-200/50 dark:border-purple-700/50 flex flex-col md:flex-row">
                <!-- Image -->
                <div class="relative mb-6 md:mb-0 md:mr-6 h-48 md:h-auto md:w-1/3 rounded-lg overflow-hidden shadow-md flex-shrink-0">
                    <img src="/DuAnWebDatLichNail/app/components/img/dv3.jpg" alt="Special Treatments" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                
                <div class="relative z-10 flex-1">
                    <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white font-sans">
                        Special Treatments
                    </h3>
                    <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed font-sans">
                        Experience our signature treatments designed for ultimate relaxation and beauty.
                    </p>
                    <ul class="space-y-2 text-gray-700 dark:text-gray-300 font-sans">
                        <li class="flex items-center"><span class="text-purple-500 mr-2">•</span> Russian Manicure</li>
                        <li class="flex items-center"><span class="text-purple-500 mr-2">•</span> BIAB Nails</li>
                        <li class="flex items-center"><span class="text-purple-500 mr-2">•</span> Nail Extensions</li>
                        <li class="flex items-center"><span class="text-purple-500 mr-2">•</span> Cuticle Care</li>
                    </ul>
                </div>
            </div>

            <!-- Nail Art -->
            <div class="group relative bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-amber-200/50 dark:border-amber-700/50 flex flex-col md:flex-row">
                <!-- Image -->
                <div class="relative mb-6 md:mb-0 md:mr-6 h-48 md:h-auto md:w-1/3 rounded-lg overflow-hidden shadow-md flex-shrink-0">
                    <img src="/DuAnWebDatLichNail/app/components/img/dv4.jpg" alt="Nail Art" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                
                <div class="relative z-10 flex-1">
                    <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white font-sans">
                        Nail Art
                    </h3>
                    <p class="text-gray-700 dark:text-gray-300 mb-4 leading-relaxed font-sans">
                        Let our talented artists create stunning custom designs for any occasion.
                    </p>
                    <ul class="space-y-2 text-gray-700 dark:text-gray-300 font-sans">
                        <li class="flex items-center"><span class="text-amber-500 mr-2">•</span> Custom Designs</li>
                        <li class="flex items-center"><span class="text-amber-500 mr-2">•</span> Seasonal Themes</li>
                        <li class="flex items-center"><span class="text-amber-500 mr-2">•</span> 3D Nail Art</li>
                        <li class="flex items-center"><span class="text-amber-500 mr-2">•</span> Bridal Nails</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Customer Reviews -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900 dark:text-white">What Our Clients Say</h2>
        <p class="text-center text-gray-600 dark:text-gray-400 mb-4">Real reviews from our valued customers</p>
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 text-amber-500 text-2xl mb-2">
                ⭐⭐⭐⭐⭐
            </div>
            <p class="text-gray-700 dark:text-gray-300 font-bold text-lg">5.0 out of 5 stars based on 150+ reviews</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Review 1 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "Absolutely love J.Aesthetic! The Russian manicure is perfection. The attention to detail is incredible and my nails have never looked better. The technician took her time to ensure every cuticle was perfectly cleaned and shaped. I've been coming here for 6 months now and the quality is always consistent. Highly recommend!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Sarah+M&background=random&color=fff&size=48" alt="Sarah M." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Sarah M.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Gladesville • 2 weeks ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "Best nail salon in Sydney! The BIAB nails are amazing and last for weeks without chipping. The staff are so professional, friendly, and knowledgeable. The salon is always spotlessly clean and has such a relaxing atmosphere. I love that they use high-quality products and take the time to do things properly."
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Emma+L&background=random&color=fff&size=48" alt="Emma L." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Emma L.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Ryde • 1 month ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "J.Aesthetic is my go-to for special occasions and everyday beauty. The custom nail art is absolutely stunning - they can create any design I show them. The lash services are top-notch too. I got lash extensions for my wedding and they looked perfect in all my photos. Worth every dollar and more!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Jessica+T&background=random&color=fff&size=48" alt="Jessica T." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Jessica T.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Hunters Hill • 3 weeks ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 4 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "The Gel-X extensions are incredible! They feel so natural and lightweight, I forget I'm wearing extensions. The team at J.Aesthetic really knows what they're doing. They explained the whole process to me and gave me great aftercare advice. My nails have been growing stronger underneath too!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Michelle+K&background=random&color=fff&size=48" alt="Michelle K." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Michelle K.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Chatswood • 1 week ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 5 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "Finally found my forever nail salon! The quality is consistently excellent and the atmosphere is so relaxing. J.Aesthetic is a hidden gem in Gladesville. I've tried many salons in Sydney and this is by far the best. The booking system is easy to use and they're always on time. Never rushed, always perfect results."
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Amy+P&background=random&color=fff&size=48" alt="Amy P." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Amy P.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Drummoyne • 2 weeks ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 6 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "Exceptional service every time! The precision and care they put into each manicure is unmatched. J.Aesthetic has set the bar high for nail salons in Sydney. I appreciate how they listen to what I want and offer professional suggestions. The hygiene standards are impeccable too - everything is sterilized properly."
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Lisa+W&background=random&color=fff&size=48" alt="Lisa W." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Lisa W.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">North Sydney • 4 days ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 7 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "I've been getting my nails done at J.Aesthetic for over a year now and I wouldn't go anywhere else. The nail art designs are always creative and beautifully executed. They stay up to date with all the latest trends and techniques. The staff remember my preferences which makes every visit feel personal and special."
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Rachel+B&background=random&color=fff&size=48" alt="Rachel B." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Rachel B.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Concord • 1 week ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 8 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "The spa pedicure here is absolutely divine! It's the perfect way to unwind after a long week. The massage chairs are so comfortable and the foot massage is heavenly. My feet feel so soft and refreshed afterwards. The polish application is flawless and lasts for ages. This is my monthly self-care treat!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Kate+S&background=random&color=fff&size=48" alt="Kate S." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Kate S.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Putney • 2 weeks ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 9 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "I'm so impressed with the professionalism at J.Aesthetic. They take COVID safety seriously with proper sanitization between clients. The technicians are highly skilled and certified. I love that they use premium products like OPI and CND. My gel manicure lasted 3 weeks without any lifting or chipping. Amazing value for money!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Nicole+H&background=random&color=fff&size=48" alt="Nicole H." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Nicole H.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Eastwood • 5 days ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 10 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "The acrylic nails here are the best I've ever had! They're strong, durable, and look so natural. I work with my hands a lot and these nails hold up perfectly. The shaping is always precise and the finish is smooth and glossy. The team is patient and takes time to get everything just right. Five stars all the way!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Tina+V&background=random&color=fff&size=48" alt="Tina V." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Tina V.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Strathfield • 3 weeks ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 11 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "I brought my daughter here for her first manicure and the staff were so sweet and patient with her. They made her feel special and comfortable. The salon has a lovely ambiance - modern, clean, and welcoming. We both left with beautiful nails and big smiles. This will be our new mother-daughter tradition!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Diana+C&background=random&color=fff&size=48" alt="Diana C." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Diana C.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Gladesville • 1 week ago</p>
                    </div>
                </div>
            </div>

            <!-- Review 12 -->
            <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500 text-lg">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">
                    "The 3D nail art here is out of this world! I got intricate floral designs for a wedding and received so many compliments. The artist has incredible talent and attention to detail. They also offer great advice on nail care and maintenance. The prices are very reasonable for the quality you receive. Highly recommend J.Aesthetic!"
                </p>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Priya+M&background=random&color=fff&size=48" alt="Priya M." class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-3">
                        <p class="font-bold text-gray-900 dark:text-white">Priya M.</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Parramatta • 2 weeks ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 relative overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="/DuAnWebDatLichNail/app/components/img/h18.webp" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/50"></div>
    </div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 drop-shadow-lg" style="text-shadow: 0 4px 20px rgba(0,0,0,0.5), 0 8px 30px rgba(251,146,60,0.3);">
            Ready to Book?
        </h2>
        <p class="text-xl text-white mb-8 drop-shadow-md font-semibold">
            Schedule your appointment today
        </p>
        <a href="/DuAnWebDatLichNail/booking" class="inline-block px-10 py-4 bg-gradient-to-r from-amber-400 to-amber-500 text-white rounded-full font-bold text-lg hover:shadow-2xl transition transform hover:scale-110 shadow-xl" style="box-shadow: 0 8px 25px rgba(251,146,60,0.4), inset 0 1px 0 rgba(255,255,255,0.3);">
            Book Now
        </a>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Services - J.Aesthetic';
require_once APP_PATH . '/views/layout.php';
?>

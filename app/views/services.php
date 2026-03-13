<?php
ob_start();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-gray-900 dark:to-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-bold text-gray-900 dark:text-white mb-4">Our Services</h1>
        <p class="text-xl text-gray-700 dark:text-gray-300">Professional nail care services tailored to your needs</p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($services as $service): ?>
                <?php include APP_PATH . '/components/ServiceCard.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Service Categories -->
<section class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">Service Categories</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white dark:bg-gray-900 p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">💅 Manicures</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    From classic French manicures to trendy nail art designs, our expert technicians deliver flawless results.
                </p>
                <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                    <li>✓ Classic Manicure</li>
                    <li>✓ Gel Manicure</li>
                    <li>✓ Acrylic Nails</li>
                    <li>✓ Nail Art Design</li>
                </ul>
            </div>

            <div class="bg-white dark:bg-gray-900 p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">🦶 Pedicures</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Relax and rejuvenate with our luxurious pedicure treatments using premium products.
                </p>
                <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                    <li>✓ Classic Pedicure</li>
                    <li>✓ Gel Pedicure</li>
                    <li>✓ Spa Pedicure</li>
                    <li>✓ Foot Massage</li>
                </ul>
            </div>

            <div class="bg-white dark:bg-gray-900 p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">✨ Special Treatments</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Experience our signature treatments designed for ultimate relaxation and beauty.
                </p>
                <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                    <li>✓ Russian Manicure</li>
                    <li>✓ BIAB Nails</li>
                    <li>✓ Nail Extensions</li>
                    <li>✓ Cuticle Care</li>
                </ul>
            </div>

            <div class="bg-white dark:bg-gray-900 p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">🎨 Nail Art</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Let our talented artists create stunning custom designs for any occasion.
                </p>
                <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                    <li>✓ Custom Designs</li>
                    <li>✓ Seasonal Themes</li>
                    <li>✓ 3D Nail Art</li>
                    <li>✓ Bridal Nails</li>
                </ul>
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review1.jpg" alt="Sarah M." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review2.jpg" alt="Emma L." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review3.jpg" alt="Jessica T." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review4.jpg" alt="Michelle K." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review5.jpg" alt="Amy P." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review6.jpg" alt="Lisa W." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review7.jpg" alt="Rachel B." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review8.jpg" alt="Kate S." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review9.jpg" alt="Nicole H." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review10.jpg" alt="Tina V." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review11.jpg" alt="Diana C." class="w-12 h-12 rounded-full object-cover">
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
                    <img src="/DuAnWebDatLichNail/app/components/img/review12.jpg" alt="Priya M." class="w-12 h-12 rounded-full object-cover">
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
<section class="py-16 bg-gradient-to-r from-amber-400 to-amber-600 dark:from-amber-900 dark:to-amber-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-serif font-bold text-white mb-4">Ready to Book?</h2>
        <p class="text-amber-50 mb-6">Schedule your appointment today</p>
        <a href="/booking" class="inline-block px-8 py-3 bg-white text-amber-600 rounded-full font-bold hover:shadow-lg transition">
            Book Now
        </a>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Services - J.Aesthetic';
require_once APP_PATH . '/views/layout.php';
?>

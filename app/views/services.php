<?php
ob_start();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-gray-900 dark:to-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Our Services</h1>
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
        <h2 class="text-4xl font-serif font-bold text-center mb-12 text-gray-900 dark:text-white">Service Categories</h2>
        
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
